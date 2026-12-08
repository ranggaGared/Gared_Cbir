@extends('layouts.app')

@section('title', 'Cari Gambar')

@section('content')
<h3>Cari Gambar Berdasarkan Gambar</h3>
<p class="text-muted">Unggah sebuah gambar, sistem akan mencari gambar yang warnanya paling mirip di database.</p>

<form action="{{ route('images.search') }}" method="POST" enctype="multipart/form-data" class="card card-body col-md-8">
    @csrf
    <div class="mb-3">
        <label for="query_image" class="form-label">Gambar Query</label>
        <input type="file" name="query_image" id="query_image" class="form-control" accept=".jpg,.jpeg,.png,image/jpeg,image/png" required>
    </div>
    <div>
        <button type="submit" class="btn btn-success">Cari Gambar Mirip</button>
    </div>
</form>
@endsection