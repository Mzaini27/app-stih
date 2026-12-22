<?php

namespace App\Http\Controllers;

use App\Models\Berita;
use App\Models\Fasilitas;
use App\Models\LegalService;
use App\Models\Pengumuman;
use App\Models\Prodi;
use Illuminate\Http\Request;
use Illuminate\View\View;

class PublicPageController extends Controller
{
    public function home(): View
    {
        return view('beranda', [
            'latestNews' => Berita::published()->latest('published_at')->take(3)->get(),
            'latestAnnouncements' => Pengumuman::active()->latest()->take(3)->get(),
            'featuredLegalServices' => LegalService::published()->where('tipe', 'bantuan_hukum')->latest()->take(2)->get(),
            'featuredLegalArticles' => LegalService::published()->where('tipe', 'artikel_hukum')->latest()->take(2)->get(),
        ]);
    }

    public function profile(): View
    {
        return view('profil-akademik', [
            'prodis' => Prodi::query()->orderBy('nama')->paginate(4, ['*'], 'prodis_page'),
            'fasilitas' => Fasilitas::query()->orderBy('nama')->paginate(6, ['*'], 'fasilitas_page'),
        ]);
    }

    public function news(Request $request): View
    {
        $search = $request->string('q')->trim()->value();

        return view('berita-pengumuman', [
            'beritas' => Berita::published()
                ->when($search, fn ($query) => $query->where('judul', 'like', "%{$search}%"))
                ->latest('published_at')
                ->paginate(6, ['*'], 'berita_page')
                ->withQueryString(),
            'pengumumans' => Pengumuman::active()
                ->when($search, fn ($query) => $query->where('judul', 'like', "%{$search}%"))
                ->latest()
                ->paginate(6, ['*'], 'pengumuman_page')
                ->withQueryString(),
            'search' => $search,
        ]);
    }

    public function legalServices(Request $request): View
    {
        $selectedType = $request->query('tipe');
        if (! in_array($selectedType, ['bantuan_hukum', 'artikel_hukum'], true)) {
            $selectedType = null;
        }

        return view('layanan-bantuan-hukum', [
            'legalServices' => LegalService::published()
                ->where('tipe', 'bantuan_hukum')
                ->latest()
                ->paginate(4, ['*'], 'services_page')
                ->withQueryString(),
            'legalArticles' => LegalService::published()
                ->where('tipe', 'artikel_hukum')
                ->latest()
                ->paginate(4, ['*'], 'articles_page')
                ->withQueryString(),
            'selectedType' => $selectedType,
        ]);
    }

    public function beritaDetail(string $slug): View
    {
        return view('public.detail', [
            'item' => Berita::published()->where('slug', $slug)->firstOrFail(),
            'type' => 'Berita',
            'summary' => 'ringkasan',
            'body' => 'isi',
            'reference' => 'sumber_url',
            'backRoute' => 'news',
        ]);
    }

    public function pengumumanDetail(string $slug): View
    {
        return view('public.detail', [
            'item' => Pengumuman::active()->where('slug', $slug)->firstOrFail(),
            'type' => 'Pengumuman',
            'summary' => null,
            'body' => 'isi',
            'reference' => null,
            'backRoute' => 'news',
        ]);
    }

    public function legalDetail(string $slug): View
    {
        return view('public.detail', [
            'item' => LegalService::published()->where('slug', $slug)->firstOrFail(),
            'type' => 'Layanan Bantuan Hukum & Artikel',
            'summary' => 'ringkasan',
            'body' => 'isi',
            'reference' => 'sumber_referensi',
            'backRoute' => 'legal-services',
        ]);
    }
}
