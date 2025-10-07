<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Kategori;
use App\Models\Artikel;

class FrontController extends Controller
{
    public function index(Request $request)
    {     
        $semuaArtikel = Artikel::latest()->get();
        $beritaBaru = $semuaArtikel->take(3);
        $beritaLainya = $semuaArtikel->slice(3); 
        $kategori = Kategori::all();

        $filterArtikel = Artikel::when($request->id_kategori, function ($query) use ($request) {
            return $query->where('id_kategori', $request->id_kategori);
        })->get();

        return view('welcome', compact('beritaBaru','beritaLainya','kategori','filterArtikel'));
    }

    public function show($id)
    {
        $artikel = Artikel::find($id);
        return view('tampilan', compact('artikel'));
    }
}
