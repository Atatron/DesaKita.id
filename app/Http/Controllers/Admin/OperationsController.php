<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\{Complaint, ContactMessage, Letter, News, Poll, Setting, User};
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class OperationsController extends Controller
{
    public function dashboard(Request $request)
    {
        $user = $request->user();
        $super = $user->isSuperAdmin();
        $letterStatus = $super ? 'diverifikasi' : 'diajukan';

        $letters = Letter::with('user')->where('status', $letterStatus)->oldest()->limit(6)->get();
        $complaints = Complaint::with('user')->where('status', '!=', 'selesai')->latest()->limit(6)->get();
        $queue = $letters->map(fn ($l) => [
            'title' => $l->type, 'who' => $l->user->name, 'kind' => 'E-Surat',
            'status' => $super ? 'Menunggu TTE' : 'Diajukan', 'tone' => 'waiting',
            'btn' => $super ? 'Tanda tangani' : 'Verifikasi', 'primary' => $super,
            'url' => route('admin.letters', ['status' => $letterStatus]),
        ])->concat($complaints->map(fn ($c) => [
            'title' => $c->title, 'who' => $c->user->name, 'kind' => 'Pengaduan',
            'status' => ucfirst($c->status), 'tone' => $c->status === 'diproses' ? 'progress' : 'waiting',
            'btn' => 'Tindak lanjut', 'primary' => false, 'url' => route('admin.complaints'),
        ]))->take(6);

        $verif = Letter::where('status', 'diajukan')->count();
        $tte = Letter::where('status', 'diverifikasi')->count();
        $openComplaints = Complaint::where('status', '!=', 'selesai')->count();
        $unread = ContactMessage::where('is_read', false)->count();
        $openPolls = Poll::where('is_open', true)->count();

        return view('admin.dashboard', [
            'super' => $super,
            'verif' => $verif, 'tte' => $tte,
            'letterCount' => $verif + $tte,
            'openComplaints' => $openComplaints,
            'unread' => $unread,
            'openPolls' => $openPolls,
            'waiting' => $verif + $tte + $openComplaints + $unread,
            'queue' => $queue,
            'polls' => $super ? Poll::with('votes')->latest()->limit(3)->get() : collect(),
            'messages' => $super ? collect() : ContactMessage::latest()->limit(3)->get(),
            'wargaCount' => User::where('role', 'warga')->count(),
            'newsCount' => News::where('is_published', true)->count(),
        ]);
    }

    /* ---------- Pengaturan situs (Super Admin) ---------- */
    public function settings()
    {
        return view('admin.settings', ['groups' => config('cms.settings')]);
    }

    public function saveSettings(Request $request)
    {
        foreach (config('cms.settings') as $fields) {
            foreach ($fields as $key => [$type]) {
                $val = $type === 'checkbox' ? ($request->boolean($key) ? '1' : '0') : $request->input($key);
                Setting::put($key, $val);
            }
        }
        return back()->with('ok', 'Pengaturan disimpan.');
    }

    /* ---------- E-Surat ---------- */
    public function letters(Request $request)
    {
        $status = $request->query('status');
        $rows = Letter::with('user')->when($status, fn ($q) => $q->where('status', $status))->latest()->paginate(15)->withQueryString();
        return view('admin.letters', compact('rows', 'status'));
    }

    public function letterAction(Request $request, Letter $letter)
    {
        $user = $request->user();
        $action = $request->validate(['action' => 'required|in:revisi,verifikasi,terbitkan,kembalikan', 'note' => 'nullable|string|max:1000'])['action'];
        $note = $request->input('note');

        if (in_array($action, ['revisi', 'verifikasi'], true)) {
            abort_unless($letter->status === 'diajukan' || $user->isSuperAdmin(), 403);
            if ($action === 'revisi') {
                if (! $note) return back()->withErrors(['note' => 'Catatan revisi wajib diisi.']);
                $letter->update(['status' => 'perlu_revisi', 'note' => $note]);
            } else {
                $letter->update(['status' => 'diverifikasi', 'note' => null]);
            }
        } else {
            abort_unless($user->isSuperAdmin(), 403, 'Hanya Super Admin yang dapat menyetujui & menandatangani (TTE).');
            if ($letter->status !== 'diverifikasi') return back()->withErrors(['note' => 'Surat ini tidak sedang menunggu persetujuan.']);
            if ($action === 'kembalikan') {
                if (! $note) return back()->withErrors(['note' => 'Catatan perbaikan wajib diisi.']);
                $letter->update(['status' => 'diajukan', 'note' => 'Dikembalikan Super Admin: '.$note]);
            } else {
                $letter->update([
                    'status' => 'terbit', 'issued_at' => now(), 'note' => null,
                    'letter_number' => sprintf('%03d/SKD/%s/%s', $letter->id, now()->format('m'), now()->format('Y')),
                    'verify_code' => Str::upper(Str::random(12)),
                ]);
            }
        }
        return back()->with('ok', 'Status surat diperbarui.');
    }

    /* ---------- Pengaduan ---------- */
    public function complaints(Request $request)
    {
        $status = $request->query('status');
        $rows = Complaint::with('user')->when($status, fn ($q) => $q->where('status', $status))->latest()->paginate(15)->withQueryString();
        return view('admin.complaints', compact('rows', 'status'));
    }

    public function complaintUpdate(Request $request, Complaint $complaint)
    {
        $complaint->update($request->validate([
            'status' => 'required|in:diterima,diproses,selesai', 'assigned_to' => 'nullable|string|max:100', 'progress_note' => 'nullable|string|max:2000',
        ]));
        return back()->with('ok', 'Aduan diperbarui.');
    }

    /* ---------- Pesan kontak ---------- */
    public function messages()
    {
        return view('admin.messages', ['rows' => ContactMessage::latest()->paginate(15)]);
    }

    public function messageRead(ContactMessage $message)
    {
        $message->update(['is_read' => true]);
        return back();
    }

    public function messageDelete(ContactMessage $message)
    {
        $message->delete();
        return back()->with('ok', 'Pesan dihapus.');
    }

    /* ---------- Voting: hasil ---------- */
    public function pollResults(Poll $poll)
    {
        return view('admin.poll', ['poll' => $poll->load('votes')]);
    }
}
