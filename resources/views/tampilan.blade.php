@extends('layouts.app')

<div class="container my-5">
    <div class="card shadow-lg border-0 rounded-4">
        @if($artikel)
            <div class="card-body p-5">

                <div class="text-center mb-4">
                    <h1 class="fw-bold">{{ $artikel->judul }}</h1>
                    <span class="badge bg-success mt-2">{{ $artikel->kategori->kategori }}</span>
                </div>

                <div class="text-center mb-5">
                    <img src="{{ asset('storage/artikel/'.$artikel->foto)}}" alt="Gambar Artikel"
                        class="img-fluid rounded-3" style="max-height: 400px; object-fit: cover;">
                </div>

                <div class="fs-5 lh-lg" style="text-align: justify;" id="berita">
                    {!! nl2br(e($artikel->deskripsi)) !!}
                </div>

                <div class="text-end mt-4">
                    <small class="text-muted">Dipublikasikan pada: {{ $artikel->created_at->format('d M Y') }}</small>
                </div>
                <a href="/" class="btn btn-info">Kembali</a>
            </div>
        @else
            <div class="card-body text-center py-5">
                <h4>Artikel tidak ditemukan.</h4>
            </div>
        @endif
    </div>
</div>

