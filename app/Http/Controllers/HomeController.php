<?php

namespace App\Http\Controllers;

use App\Models\Paket;
use Illuminate\Http\Request;

class HomeController extends Controller
{
    public function index()
    {
        return view('home');
    }

    public function about()
    {
        return view('about');
    }

    public function layanan()
    {
        $pakets = Paket::all();
        return view('layanan', compact('pakets'));
    }

    public function detailPaket($id)
    {
        $paket = Paket::where('id_paket', $id)->firstOrFail();
        return view('layanan-detail', compact('paket'));
    }

    public function kontak()
    {
        return view('kontak');
    }
}
