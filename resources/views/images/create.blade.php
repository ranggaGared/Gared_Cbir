@extends('layouts.app')

@section('title', 'Tambah Gambar')

@section('content')
<h3>Tambah Gambar</h3>

@if ($errors->any())
    <div class="alert alert-danger">
        <ul class="mb-0">
            @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
@endif

@if (session('error'))
    <div class="alert alert-danger">{{ session('error') }}</div>
@endif

<form action="{{ route('images.store') }}" method="POST" enctype="multipart/form-data" class="card p-4 bg-white col-md-8">
    @csrf

    <div class="mb-3">
        <label for="name" class="form-label">Nama Gambar</label>
        <input type="text" name="name" id="name" value="{{ old('name') }}" class="form-control" required>
    </div>

    <div class="mb-3">
        <label for="description" class="form-label">Deskripsi</label>
        <textarea name="description" id="description" rows="3" class="form-control">{{ old('description') }}</textarea>
    </div>

    <div class="mb-3">
        <label for="image" class="form-label">File Gambar (jpg, jpeg, png - maks. 2 MB)</label>
        <input type="file" name="image" id="image" accept=".jpg,.jpeg,.png,image/jpeg,image/png" class="form-control" required>
    </div>

    <div>
        <button type="submit" class="btn btn-primary">Simpan</button>
        <a href="{{ route('images.index') }}" class="btn btn-secondary">Kembali</a>
    </div>
</form>
@endsection