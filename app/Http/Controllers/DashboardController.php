<?php

namespace App\Http\Controllers;

use App\Models\Berita;
use App\Models\Fasilitas;
use App\Models\LegalService;
use App\Models\Pengumuman;
use App\Models\Prodi;
use App\Models\User;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function __invoke(): View
    {
        return view('panel-admin', [
            'counts' => [
                'beritas' => Berita::count(),
                'pengumumans' => Pengumuman::count(),
                'legal_services' => LegalService::count(),
                'prodis' => Prodi::count(),
                'fasilitas' => Fasilitas::count(),
                'users' => User::count(),
            ],
        ]);
    }
}
