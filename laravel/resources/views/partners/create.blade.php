
@extends('layouts.app')

@section('title', 'Tambah Mitra')

@section('content')
<div class="partner-page">
    <div class="form-container">
        <h2>Tambah Mitra</h2>
        <p class="text-muted mb-20">Isi data lembaga mitra di bawah ini.</p>

        <form action="{{ route('partners.store') }}" method="POST" enctype="multipart/form-data">
            @csrf
            @include('partners._form')

            <div class="form-actions">
                <button type="submit" class="btn btn-primary">Simpan</button>
                <a href="{{ route('partners.index') }}" class="btn btn-secondary">Batal</a>
            </div>
        </form>
    </div>
</div>
@endsection
