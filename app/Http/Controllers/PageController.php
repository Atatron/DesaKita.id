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

    public function infografis()
    {
        $stats = Statistic::orderBy('sort_order')->get()->groupBy('category');
        return view('public.infografis', [
            'stats' => $stats,
            'points' => MapPoint::where('status', 'disetujui')->get(),
        ]);
    }

    public function pemerintahan(Request $request)
    {
        $year = Budget::max('year');
        $budgets = Budget::where('year', $year)->get();
        return view('public.pemerintahan', [
            'officials' => Official::orderBy('sort_order')->get(),
            'year' => $year,
            'budgets' => $budgets,
            'aids' => AidProgram::all(),
        ]);
    }

    public function berita(Request $request, ?string $slug = null)
    {
        $q = News::where('is_published', true)->where('published_at', '<=', now());
        $detail = $slug ? (clone $q)->where('slug', $slug)->firstOrFail() : null;

        $list = (clone $q)->when($request->kategori, fn ($x, $c) => $x->where('category', $c))
            ->when($request->q, fn ($x, $s) => $x->where('title', 'like', "%{$s}%"))
            ->orderByDesc('published_at')->paginate(6)->withQueryString();

        $month = $request->query('bulan') ? \Carbon\Carbon::parse($request->query('bulan').'-01') : now()->startOfMonth();
        $events = Event::whereBetween('event_date', [$month->copy()->startOfMonth(), $month->copy()->endOfMonth()])
            ->orderBy('event_date')->get();

        return view('public.berita', [
            'detail' => $detail, 'list' => $list, 'month' => $month, 'events' => $events,
            'disaster' => News::where('is_published', true)->where('category', 'bencana')->orderByDesc('published_at')->limit(3)->get(),
            'contacts' => EmergencyContact::orderBy('sort_order')->get(),
        ]);
    }

    public function galpot(Request $request)
    {
        $tab = in_array($request->tab, ['wisata', 'umkm', 'supplier', 'galeri', 'tani']) ? $request->tab : 'wisata';
        return view('public.galpot', [
            'tab' => $tab,
            'items' => $tab === 'tani' ? collect() : Showcase::where('type', $tab)->where('status', 'disetujui')->latest()->get(),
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
