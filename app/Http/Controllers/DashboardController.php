<?php

namespace App\Http\Controllers;

use App\Models\Berita;
use App\Models\Fasilitas;
use App\Models\LegalService;
use App\Models\Pengumuman;
use App\Models\Prodi;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function __invoke(Request $request): View
    {
        $user = $request->user();
        $isAdmin = $user && $user->role === 'admin';
        $search = $request->string('q')->trim()->value();
        $needle = Str::lower($search);

        $rows = collect();

        foreach (Berita::latest('updated_at')->take(5)->get() as $item) {
            $rows->push([
                'code' => 'BR-'.str_pad((string) $item->id, 3, '0', STR_PAD_LEFT),
                'title' => $item->judul,
                'module' => 'Berita',
                'date' => $item->published_at ?? $item->updated_at,
                'status' => $item->published_at && $item->published_at->lte(now()) ? 'Terbit' : 'Draft',
                'status_tone' => $item->published_at && $item->published_at->lte(now()) ? 'success' : 'warning',
                'show_url' => route('admin.beritas.show', $item->id),
                'edit_url' => route('admin.beritas.edit', $item->id),
                'delete_url' => route('admin.beritas.destroy', $item->id),
            ]);
        }

        foreach (Pengumuman::latest('updated_at')->take(5)->get() as $item) {
            $rows->push([
                'code' => 'PG-'.str_pad((string) $item->id, 3, '0', STR_PAD_LEFT),
                'title' => $item->judul,
                'module' => 'Pengumuman',
                'date' => $item->updated_at,
                'status' => $item->is_active ? 'Aktif' : 'Nonaktif',
                'status_tone' => $item->is_active ? 'success' : 'warning',
                'show_url' => route('admin.pengumumans.show', $item->id),
                'edit_url' => route('admin.pengumumans.edit', $item->id),
                'delete_url' => route('admin.pengumumans.destroy', $item->id),
            ]);
        }

        foreach (LegalService::latest('updated_at')->take(5)->get() as $item) {
            $rows->push([
                'code' => 'LBH-'.str_pad((string) $item->id, 2, '0', STR_PAD_LEFT),
                'title' => $item->judul,
                'module' => $item->tipe === 'bantuan_hukum' ? 'Bantuan Hukum' : 'Artikel Hukum',
                'date' => $item->updated_at,
                'status' => $item->status === 'published' ? 'Terbit' : 'Draft',
                'status_tone' => $item->status === 'published' ? 'success' : 'warning',
                'show_url' => route('admin.legal-services.show', $item->id),
                'edit_url' => route('admin.legal-services.edit', $item->id),
                'delete_url' => route('admin.legal-services.destroy', $item->id),
            ]);
        }

        if ($isAdmin) {
            foreach (Prodi::latest('updated_at')->take(4)->get() as $item) {
                $rows->push([
                    'code' => 'PS-'.str_pad((string) $item->id, 3, '0', STR_PAD_LEFT),
                    'title' => $item->jenjang.' '.$item->nama,
                    'module' => 'Program Studi',
                    'date' => $item->updated_at,
                    'status' => $item->akreditasi,
                    'status_tone' => 'gold',
                    'show_url' => route('admin.prodis.show', $item->id),
                    'edit_url' => route('admin.prodis.edit', $item->id),
                    'delete_url' => route('admin.prodis.destroy', $item->id),
                ]);
            }

            foreach (Fasilitas::latest('updated_at')->take(4)->get() as $item) {
                $rows->push([
                    'code' => 'FS-'.str_pad((string) $item->id, 3, '0', STR_PAD_LEFT),
                    'title' => $item->nama,
                    'module' => 'Fasilitas',
                    'date' => $item->updated_at,
                    'status' => $item->kategori,
                    'status_tone' => 'navy',
                    'show_url' => route('admin.fasilitas.show', $item->id),
                    'edit_url' => route('admin.fasilitas.edit', $item->id),
                    'delete_url' => route('admin.fasilitas.destroy', $item->id),
                ]);
            }
        }

        $recentRecords = $rows
            ->when($needle !== '', function ($collection) use ($needle) {
                return $collection->filter(fn (array $row) => Str::contains(Str::lower($row['code'].' '.$row['title'].' '.$row['module'].' '.$row['status']), $needle));
            })
            ->sortByDesc(fn (array $row) => optional($row['date'])->timestamp ?? 0)
            ->take(10)
            ->values();

        return view('panel-admin', [
            'counts' => [
                'beritas' => Berita::count(),
                'pengumumans' => Pengumuman::count(),
                'legal_services' => LegalService::count(),
                'prodis' => Prodi::count(),
                'fasilitas' => Fasilitas::count(),
                'users' => User::count(),
            ],
            'recentRecords' => $recentRecords,
            'search' => $search,
        ]);
    }
}
