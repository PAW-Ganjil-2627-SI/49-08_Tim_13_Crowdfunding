
@extends('layouts.app')

@section('title', $partner->nama_lembaga)

@section('content')
<div class="partner-page">
    <div class="detail-card">
        <div class="detail-header">
            @if ($partner->logo)
                <img src="{{ asset('storage/' . $partner->logo) }}" alt="Logo {{ $partner->nama_lembaga }}">
            @endif
            <div>
                <h2>{{ $partner->nama_lembaga }}</h2>
                <p class="text-muted">Mitra Mr. Buas</p>
            </div>
        </div>

        <div class="detail-info">
            <h4>Deskripsi</h4>
            <p>{{ $partner->deskripsi }}</p>
        </div>

        <div class="detail-info">
            <h4>Alamat</h4>
            <p>{{ $partner->alamat }}</p>
        </div>

        <div class="detail-info">
            <h4>Penanggung Jawab (PIC)</h4>
            <p>{{ $partner->nama_pic }} &middot; {{ $partner->telepon_pic }}</p>
        </div>

        <a href="{{ url()->previous() === url()->current() ? route('partners.index') : url()->previous() }}" class="btn-back">&larr; Kembali</a>
    </div>
</div>
@endsection
