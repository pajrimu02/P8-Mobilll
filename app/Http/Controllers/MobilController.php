<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Mobil;

class MobilController extends Controller
{
    // tampil data
    public function index()
    {
        $mobils = Mobil::all();

        return view('mobil.index', compact('mobils'));
    }

    // tampil form tambah
    public function create()
    {
        return view('mobil.create');
    }

    // simpan data
    public function store(Request $request)
{
    Mobil::create([
        'merk' => $request->merk,
        'warna' => $request->warna,
        'tahun' => $request->tahun,
        'nama_mobil' => $request->nama_mobil,
        'harga' => $request->harga
    ]);

    return redirect()->route('mobil.index');
}
}