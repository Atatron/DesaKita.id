<?php

namespace App\Http\Controllers;

use App\Models\{AidProgram, Budget, ContactMessage, CropInfo, EmergencyContact, Event, Faq, Letter, MapPoint, News, Official, Poll, Setting, Showcase, Statistic, Complaint};
use Illuminate\Http\Request;

class PageController extends Controller
{
    public function home()
    {
        return view('public.home', [
            'latestNews' => News::where('is_published', true)->orderByDesc('published_at')->limit(3)->get(),
            'nextEvents' => Event::whereDate('event_date', '>=', today())->orderBy('event_date')->limit(3)->get(),
            'quick' => Statistic::where('category', 'penduduk')->orderBy('sort_order')->limit(4)->get(),
        ]);
    }

    public function profil()
    {
        return view('public.profil', [
            'head' => Official::where('is_active', true)->orderBy('sort_order')->first(),
        ]);
    }

    public function infografis(Request $request)
    {
        $tab = in_array($request->tab, ['peta', 'profil', 'sdgs']) ? $request->tab : 'peta';
        return view('public.infografis', [
            'tab' => $tab,
            'stats' => Statistic::orderBy('sort_order')->get()->groupBy('category'),
            'points' => MapPoint::where('status', 'disetujui')->get(),
        ]);
    }

    public function pemerintahan(Request $request)
    {
        $tab = in_array($request->tab, ['struktur', 'dana', 'bansos']) ? $request->tab : 'struktur';
        $years = Budget::select('year')->distinct()->orderByDesc('year')->pluck('year');
        $year = (int) ($request->year ?: $years->first());
        return view('public.pemerintahan', [
            'tab' => $tab,
            'officials' => Official::orderBy('sort_order')->get(),
            'year' => $year, 'years' => $years,
            'budgets' => Budget::where('year', $year)->get(),
            'aids' => AidProgram::all(),
            'stats' => Statistic::whereIn('category', ['desil', 'prioritas'])->orderBy('sort_order')->get()->groupBy('category'),
        ]);
    }

    public function berita(Request $request, ?string $slug = null)
    {
        $q = News::where('is_published', true)->where('published_at', '<=', now());
        $detail = $slug ? (clone $q)->where('slug', $slug)->firstOrFail() : null;

        $list = (clone $q)->when($request->kategori, fn ($x, $c) => $x->where('category', $c))
            ->when($request->q, fn ($x, $s) => $x->where('title', 'like', "%{$s}%"))
            ->orderByDesc('published_at')->paginate(6)->withQueryString();

        $bulan = $request->query('bulan');
        $month = is_string($bulan) && preg_match('/^\d{4}-(0[1-9]|1[0-2])$/', $bulan)
            ? \Carbon\Carbon::createFromFormat('!Y-m', $bulan)
            : now()->startOfMonth();
        $inMonth = fn ($m) => Event::whereBetween('event_date', [$m->copy()->startOfMonth(), $m->copy()->endOfMonth()])->orderBy('event_date');
        // Bila bulan ini belum punya agenda, tampilkan bulan agenda terdekat.
        if (! $bulan && ! $inMonth($month)->exists()) {
            $next = Event::where('event_date', '>=', now()->startOfDay())->orderBy('event_date')->first();
            if ($next) $month = $next->event_date->copy()->startOfMonth();
        }
        $events = $inMonth($month)->get();

        return view('public.berita', [
            'detail' => $detail, 'list' => $list, 'month' => $month, 'events' => $events,
            'disaster' => News::where('is_published', true)->where('category', 'bencana')->orderByDesc('published_at')->limit(3)->get(),
            'contacts' => EmergencyContact::orderBy('sort_order')->get(),
        ]);
    }

    public function galpot(Request $request)
    {
        $tab = in_array($request->tab, ['semua', 'wisata', 'umkm', 'supplier', 'galeri', 'tani']) ? $request->tab : 'semua';
        return view('public.galpot', [
            'tab' => $tab,
            'items' => $tab === 'tani' ? collect() : Showcase::where('status', 'disetujui')->when($tab !== 'semua', fn ($q) => $q->where('type', $tab))->when($request->q, fn ($q, $s) => $q->where('name', 'like', "%{$s}%"))->orderBy('type')->orderBy('id')->get(),
            'crops' => CropInfo::all(),
        ]);
    }

    public function pelayanan(Request $request)
    {
        $user = $request->user();
        $warga = $user && $user->isWarga() && ! $user->must_change_password;
        return view('public.pelayanan', [
            'warga' => $warga,
            'complaints' => $warga ? Complaint::where('user_id', $user->id)->latest()->get() : collect(),
            'letters' => $warga ? Letter::where('user_id', $user->id)->latest()->get() : collect(),
            'polls' => Poll::with('votes')->latest()->get(),
            'myVotes' => $warga ? \App\Models\PollVote::where('user_id', $user->id)->pluck('option_index', 'poll_id') : collect(),
            'letterTypes' => self::LETTER_TYPES,
            'complaintCategories' => self::COMPLAINT_CATEGORIES,
        ]);
    }

    public function kontak()
    {
        return view('public.kontak', ['contacts' => EmergencyContact::orderBy('sort_order')->get()]);
    }

    public function kontakKirim(Request $request)
    {
        $data = $request->validate([
            'name' => 'required|string|max:100', 'email' => 'nullable|email|max:120',
            'subject' => 'nullable|string|max:150', 'message' => 'required|string|max:3000',
        ]);
        ContactMessage::create($data);
        return back()->with('ok', 'Pesan Anda terkirim. Terima kasih, kami akan menindaklanjuti.');
    }

    public function verifikasi(string $code)
    {
        $letter = Letter::with('user')->where('verify_code', $code)->where('status', 'terbit')->first();
        return view('public.verifikasi', ['letter' => $letter]);
    }

    public const LETTER_TYPES = [
        'Surat Keterangan Domisili', 'Surat Keterangan Tidak Mampu', 'Surat Keterangan Usaha',
        'Surat Pengantar KTP/KK', 'Surat Keterangan Kelahiran', 'Surat Pengantar SKCK',
    ];

    public const COMPLAINT_CATEGORIES = [
        'Infrastruktur & Jalan', 'Kebersihan & Lingkungan', 'Keamanan & Ketertiban',
        'Pelayanan Administrasi', 'Kesehatan', 'Lainnya',
    ];
}
