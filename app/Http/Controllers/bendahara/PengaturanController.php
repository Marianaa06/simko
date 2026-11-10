<?php

namespace App\Http\Controllers\Bendahara;

use App\Http\Controllers\Controller;
use App\Models\PengaturanOrganisasi;

class PengaturanController extends Controller
{
    public function index()
    {
        $pengaturan = PengaturanOrganisasi::first();

        return view('bendahara.pengaturan.index', compact('pengaturan'));
    }
}
