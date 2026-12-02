
@extends('layouts.app')

@section('title', 'Edit Mitra')

@section('content')
<div class="partner-page">
    <div class="form-container">
        <h2>Edit Mitra</h2>
        <p class="text-muted mb-20">Perbarui data {{ $partner->nama_lembaga }}.</p>

        <form action="{{ route('partners.update', $partner) }}" method="POST" enctype="multipart/form-data">
            @csrf
            @method('PUT')
            @include('partners._form')

            <div class="form-actions">
                <button type="submit" class="btn btn-primary">Perbarui</button>
                <a href="{{ route('partners.index') }}" class="btn btn-secondary">Batal</a>
            </div>
        </form>
    </div>
</div>
@endsection
