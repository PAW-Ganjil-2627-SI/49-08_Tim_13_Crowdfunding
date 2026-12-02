
@extends('layouts.app')

@section('title', 'Mitra Kami')

@section('content')
<div class="partner-page">
    <h2 style="margin-top:20px;">Mitra Kami</h2>
    <p class="text-muted">Lembaga yang bekerja sama dengan Mr. Buas.</p>

    <form method="GET" action="{{ route('partners.public') }}" class="partner-search">
        <input type="text" name="q" placeholder="Cari nama lembaga..." value="{{ request('q') }}">
    </form>

    <div class="partner-card-container">
        @forelse ($partners as $partner)
            <div class="partner-card">
                <div class="partner-logo-wrapper">
                    @if ($partner->logo)
                        <img src="{{ asset('storage/' . $partner->logo) }}" alt="Logo {{ $partner->nama_lembaga }}">
                    @else
                        <span class="text-muted">Tanpa logo</span>
                    @endif
                </div>
                <div class="partner-card-body">
                    <h3>{{ $partner->nama_lembaga }}</h3>
                    <div class="partner-info">{{ $partner->alamat }}</div>
                    <p class="partner-desc">{{ \Illuminate\Support\Str::limit($partner->deskripsi, 100) }}</p>
                    <a href="{{ route('partners.show', $partner) }}" class="btn-detail">Lihat Detail</a>
                </div>
            </div>
        @empty
            <p class="empty-row">Belum ada mitra.</p>
        @endforelse
    </div>
</div>
@endsection
