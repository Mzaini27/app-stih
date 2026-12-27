<?php

namespace App\Http\Controllers;

use App\Models\Berita;
use App\Models\Fasilitas;
use App\Models\LegalService;
use App\Models\Pengumuman;
use App\Models\Prodi;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\View\View;

class PublicPageController extends Controller
{
    public function home(): View
    {
        return view('beranda', [
            'latestNews' => Berita::published()->latest('published_at')->take(3)->get(),
            'latestAnnouncements' => Pengumuman::active()->latest()->take(4)->get(),
            'featuredLegalServices' => LegalService::published()->where('tipe', 'bantuan_hukum')->latest()->take(3)->get(),
            'featuredLegalArticles' => LegalService::published()->where('tipe', 'artikel_hukum')->latest()->take(3)->get(),
        ]);
    }

    public function profile(): View
    {
        return view('profil-akademik', [
            'prodis' => Prodi::query()->orderBy('jenjang')->orderBy('nama')->paginate(4, ['*'], 'prodis_page'),
            'fasilitas' => Fasilitas::query()->orderBy('nama')->paginate(6, ['*'], 'fasilitas_page'),
        ]);
    }

    public function news(Request $request): View
    {
        $search = $request->string('q')->trim()->value();
        $needle = $search !== '' ? '%'.Str::lower($search).'%' : null;
        $selectedKind = $request->query('jenis');
        if (! in_array($selectedKind, ['berita', 'pengumuman'], true)) {
            $selectedKind = null;
        }

        return view('berita-pengumuman', [
            'beritas' => Berita::published()
                ->when($needle, function ($query) use ($needle) {
                    $query->where(function ($sub) use ($needle) {
                        $sub->whereRaw('LOWER(judul) LIKE ?', [$needle])
                            ->orWhereRaw('LOWER(ringkasan) LIKE ?', [$needle])
                            ->orWhereRaw('LOWER(kategori) LIKE ?', [$needle]);
                    });
                })
                ->latest('published_at')
                ->paginate(6, ['*'], 'berita_page')
                ->withQueryString(),
            'pengumumans' => Pengumuman::active()
                ->when($needle, function ($query) use ($needle) {
                    $query->where(function ($sub) use ($needle) {
                        $sub->whereRaw('LOWER(judul) LIKE ?', [$needle])
                            ->orWhereRaw('LOWER(isi) LIKE ?', [$needle]);
                    });
                })
                ->latest()
                ->paginate(6, ['*'], 'pengumuman_page')
                ->withQueryString(),
            'search' => $search,
            'selectedKind' => $selectedKind,
        ]);
    }

    public function legalServices(Request $request): View
    {
        $rawType = $request->query('tipe');
        $selectedType = match ($rawType) {
            'bantuan_hukum', 'layanan' => 'bantuan_hukum',
            'artikel_hukum', 'artikel' => 'artikel_hukum',
            default => null,
        };

        return view('layanan-bantuan-hukum', [
            'legalServices' => LegalService::published()
                ->where('tipe', 'bantuan_hukum')
                ->latest()
                ->paginate(4, ['*'], 'services_page')
                ->withQueryString(),
            'legalArticles' => LegalService::published()
                ->where('tipe', 'artikel_hukum')
                ->latest()
                ->paginate(6, ['*'], 'articles_page')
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
            'backLabel' => 'Berita & Pengumuman',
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
            'backLabel' => 'Berita & Pengumuman',
        ]);
    }

    public function legalDetail(string $slug): View
    {
        $item = LegalService::published()->where('slug', $slug)->firstOrFail();

        return view('public.detail', [
            'item' => $item,
            'type' => $item->tipe === 'bantuan_hukum' ? 'Layanan Bantuan Hukum' : 'Artikel Hukum',
            'summary' => 'ringkasan',
            'body' => 'isi',
            'reference' => 'sumber_referensi',
            'backRoute' => 'legal-services',
            'backLabel' => 'Layanan Bantuan Hukum & Artikel Hukum',
        ]);
    }
}
