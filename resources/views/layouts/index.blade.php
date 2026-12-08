@extends('layouts.app')
@section('title', 'Daftar Gambar')
@section('content')
<div class="d-flex justify-content-between align-items-center mb-3">
    <h3>Daftar Gambar</h3>
    <a href="{{ route('images.create') }}" class="btn btn-primary">+ Tambah</a>
</div>
<table class="table table-bordered table-striped bg-white align-middle">
    <thead class="table-primary"><tr><th>No</th><th>Gambar</th><th>Nama</th><th>Deskripsi</th><th>Aksi</th></tr></thead>
    <tbody>
        @forelse ($images as $img)
        <tr>
            <td>{{ $loop->iteration }}</td>
            <td><img src="{{ asset('storage/' . $img->image_path) }}" width="80" class="rounded"></td>
            <td>{{ $img->name }}</td>
            <td>{{ $img->description }}</td>
            <td>
                <a href="{{ route('images.show', $img) }}" class="btn btn-info btn-sm">Detail</a>
                <a href="{{ route('images.edit', $img) }}" class="btn btn-warning btn-sm">Edit</a>
                <form action="{{ route('images.destroy', $img) }}" method="POST" class="d-inline" onsubmit="return confirm('Hapus?')">
                    @csrf @method('DELETE')<button class="btn btn-danger btn-sm">Hapus</button>
                </form>
            </td>
        </tr>
        @empty
        <tr><td colspan="5" class="text-center">Belum ada gambar.</td></tr>
        @endforelse
    </tbody>
</table>
@endsection