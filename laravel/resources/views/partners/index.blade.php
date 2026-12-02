
@extends('layouts.app')

@section('title', 'Kelola Mitra')

@section('content')
<div class="partner-page">
    <div class="admin-container">
        <div class="header-action">
            <div>
                <h2>Kelola Data Mitra</h2>
                <p class="text-muted">Tambah, ubah, dan hapus lembaga mitra.</p>
            </div>
            <a href="{{ route('partners.create') }}" class="btn btn-primary">+ Tambah Mitra</a>
        </div>

        <form method="GET" action="{{ route('partners.index') }}" class="table-tools">
            <input type="text" name="q" class="search-input" placeholder="Cari nama lembaga..." value="{{ request('q') }}">
            <div>
                <button type="submit" class="btn btn-secondary">Cari</button>
                @if (request('q'))
                    <a href="{{ route('partners.index') }}" class="btn btn-warning">Reset</a>
                @endif
            </div>
        </form>

        <div class="table-responsive">
            <table>
                <thead>
                    <tr>
                        <th>No</th>
                        <th>Logo</th>
                        <th>Nama Lembaga</th>
                        <th>PIC</th>
                        <th>Alamat</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($partners as $partner)
                        <tr>
                            <td>{{ $loop->iteration }}</td>
                            <td>
                                @if ($partner->logo)
                                    <img src="{{ asset('storage/' . $partner->logo) }}" alt="Logo {{ $partner->nama_lembaga }}" style="width:50px;height:50px;object-fit:contain;">
                                @else
                                    <span class="pic-info">-</span>
                                @endif
                            </td>
                            <td>{{ $partner->nama_lembaga }}</td>
                            <td>{{ $partner->nama_pic }}<span class="pic-info">{{ $partner->telepon_pic }}</span></td>
                            <td>{{ \Illuminate\Support\Str::limit($partner->alamat, 50) }}</td>
                            <td>
                                <a href="{{ route('partners.show', $partner) }}" class="btn-action btn-success">Detail</a>
                                <a href="{{ route('partners.edit', $partner) }}" class="btn-action btn-warning">Edit</a>
                                <form action="{{ route('partners.destroy', $partner) }}" method="POST" class="inline-form" onsubmit="return confirm('Yakin ingin menghapus mitra ini?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn-action btn-danger">Hapus</button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="6" class="empty-row">Belum ada data mitra.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection
