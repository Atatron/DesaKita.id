<?php

namespace App\Http\Controllers;

use App\Models\{Complaint, Faq, Letter, News, Poll, PollVote, Setting, Event, Official};
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class ServiceController extends Controller
{
    public function complaint(Request $request)
    {
        $data = $request->validate([
            'category' => 'required|string|max:40', 'title' => 'required|string|max:150',
            'body' => 'required|string|max:3000', 'location' => 'nullable|string|max:150',
        ]);
        $c = Complaint::create($data + ['user_id' => $request->user()->id, 'ticket' => 'ADU-'.now()->format('ymd').'-'.strtoupper(Str::random(4))]);
        return redirect()->route('pelayanan', ['tab' => 'pengaduan'])->with('ok', "Aduan terkirim. Nomor tiket: {$c->ticket}");
    }

    public function letter(Request $request)
    {
        $data = $request->validate(['type' => 'required|string|max:60', 'purpose' => 'required|string|max:1000']);
        $l = Letter::create($data + ['user_id' => $request->user()->id, 'ticket' => 'SRT-'.now()->format('ymd').'-'.strtoupper(Str::random(4))]);
        return redirect()->route('pelayanan', ['tab' => 'surat'])->with('ok', "Pengajuan surat terkirim. Nomor tiket: {$l->ticket}");
    }

    public function letterResubmit(Request $request, Letter $letter)
    {
        abort_unless($letter->user_id === $request->user()->id && $letter->status === 'perlu_revisi', 403);
        $data = $request->validate(['purpose' => 'required|string|max:1000']);
        $letter->update(['purpose' => $data['purpose'], 'status' => 'diajukan']);
        return redirect()->route('pelayanan', ['tab' => 'surat'])->with('ok', 'Pengajuan diperbaiki dan dikirim ulang.');
    }

    public function vote(Request $request, Poll $poll)
    {
        abort_unless($poll->is_open, 403);
        $data = $request->validate(['option' => 'required|integer|min:0|max:'.(count($poll->optionList()) - 1)]);
        PollVote::firstOrCreate(['poll_id' => $poll->id, 'user_id' => $request->user()->id], ['option_index' => $data['option']]);
        return redirect()->route('pelayanan', ['tab' => 'voting'])->with('ok', 'Suara Anda tercatat. Terima kasih sudah berpartisipasi.');
    }

    /** Si Deka: asisten virtual berbasis basis pengetahuan (FAQ) + data desa di database. */
    public function deka(Request $request)
    {
        $q = Str::lower(trim((string) $request->input('q')));
        abort_if($q === '', 422);

        $best = null; $score = 0;
        foreach (Faq::all() as $faq) {
            $words = array_filter(array_map('trim', explode(',', Str::lower($faq->keywords.','.$faq->question))));
            $s = 0;
            foreach ($words as $w) {
                if ($w !== '' && str_contains($q, $w)) $s += strlen($w);
            }
            // cocokkan juga per kata dari pertanyaan
            foreach (preg_split('/\W+/', Str::lower($faq->question)) as $w) {
                if (strlen($w) > 4 && str_contains($q, $w)) $s += 1;
            }
            if ($s > $score) { $score = $s; $best = $faq; }
        }

        if ($best && $score >= 3) {
            return response()->json(['answer' => $best->answer]);
        }
        if (Str::contains($q, ['berita', 'kabar', 'terbaru'])) {
            $n = News::where('is_published', true)->orderByDesc('published_at')->limit(3)->pluck('title')->map(fn ($t) => '• '.$t)->implode("\n");
            return response()->json(['answer' => "Berita terbaru desa:\n".$n]);
        }
        if (Str::contains($q, ['agenda', 'kegiatan', 'jadwal'])) {
            $n = Event::whereDate('event_date', '>=', today())->orderBy('event_date')->limit(3)->get()->map(fn ($e) => '• '.$e->event_date->translatedFormat('d M').' – '.$e->title)->implode("\n");
            return response()->json(['answer' => $n ? "Agenda terdekat:\n".$n : 'Belum ada agenda mendatang.']);
        }
        if (Str::contains($q, ['kades', 'kepala desa', 'perangkat'])) {
            $o = Official::orderBy('sort_order')->first();
            return response()->json(['answer' => $o ? "{$o->position} {$o->name}. Lihat struktur lengkap di halaman Pemerintahan." : 'Data belum tersedia.']);
        }
        return response()->json(['answer' => 'Maaf, saya belum menemukan jawabannya. Coba tanya soal surat, pengaduan, jam pelayanan, atau berita desa — atau hubungi kantor desa di '.Setting::get('phone', 'kantor desa').'.']);
    }
}
