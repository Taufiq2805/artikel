<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Artikel;
use App\Models\Kategori;

class ArtikelController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        $artikel = Artikel::latest()->get();
        return view('artikel.index', compact('artikel'));
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    { 
        $kategori = Kategori::all();
        return view('artikel.create', compact('kategori'));
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {
       $request->validate([
        'judul' => 'required',
        'deskripsi' => 'required',
        'id_kategori' => 'required|exists:kategoris,id',
        'foto' => 'nullable',
    ]);

    $artikel = new Artikel;
    $artikel->judul = $request->judul;
    $artikel->deskripsi = $request->deskripsi;
    $artikel->id_kategori = $request->id_kategori;

    if ($request->hasFile('foto')) {
        $image = $request->file('foto');
        $name = rand(1000, 9999) . $image->getClientOriginalName();
        $image->move('storage/artikel', $name);
        $artikel->foto = $name;
    }

    $artikel->save();

    return redirect()->route('artikel.index')->with('notif', 'Artikel berhasil ditambahkan!');
    
    }

    /**
     * Display the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function show($id)
    {
        $artikel = Artikel::findorfail($id);
        return view('artikel.show', compact('artikel'));
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function edit($id)
    {
        $artikel = Artikel::findOrFail($id);
        $kategori = Kategori::all();
        return view('artikel.edit', compact('artikel','kategori'));
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, $id)
    {
      $request->validate([
        'judul' => 'required',
        'deskripsi' => 'required',
        'id_kategori' => 'required|exists:kategoris,id',
        'foto' => 'nullable',
    ]);

    $artikel = Artikel::findOrFail($id);
    $artikel->judul = $request->judul;
    $artikel->deskripsi = $request->deskripsi;
    $artikel->id_kategori = $request->id_kategori;

    if ($request->hasFile('foto')) {
        $artikel->deleteImage(); // pastikan method deleteImage() ada di model
        $image = $request->file('foto');
        $name = rand(1000, 9999) . $image->getClientOriginalName();
        $image->move('storage/artikel', $name);
        $artikel->foto = $name;
    }

    $artikel->save();

    return redirect()->route('artikel.index')->with('notif', 'Artikel berhasil diperbarui!');
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroy($id)
    {
        $artikel = Artikel::findOrFail($id);
        $artikel->delete();

    return redirect()->route('artikel.index')->with('notif', 'Kategori berhasil dihapus!');
    }
}
