@extends('admin.template')
@section('content')
<div class="main-content">
    <div class="container py-4">
        <div class="d-flex justify-content-between align-items-center mb-3">
            <h3>Data Galeri</h3>
            <a href="{{ route('galleries.create') }}" class="btn btn-primary">Tambah Foto Galeri</a>
        </div>

        @if (session('success'))
            <div class="alert alert-success">{{ session('success') }}</div>
        @endif

        <div class="card shadow-sm">
            <div class="card-body">
                <table class="table table-bordered align-middle" id="table_galleries">
                    <thead>
                        <tr>
                            <th>NO</th>
                            <th>Gambar</th>
                            <th>Judul</th>
                            <th>Kategori</th>
                            <th>Deskripsi</th>
                            <th>Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($galleries as $gallery)
                        <tr>
                            <td>{{ $loop->iteration }}</td>
                            <td>
                                @if ($gallery->image && file_exists(public_path('images/' . $gallery->image)))
                                    <img src="{{ asset('images/' . rawurlencode($gallery->image)) }}" alt="{{ $gallery->title }}" class="img-thumbnail" style="width: 90px; height: 70px; object-fit: cover;">
                                @else
                                    <span class="text-muted small">No Image</span>
                                @endif
                            </td>
                            <td>{{ $gallery->title }}</td>
                            <td>{{ $gallery->category ?? '-' }}</td>
                            <td>{{ Str::limit($gallery->description ?? '-', 80) }}</td>
                            <td>
                                <a href="{{ route('galleries.edit', $gallery->id) }}" class="btn btn-sm btn-warning">Edit</a>
                                <form action="{{ route('galleries.destroy', $gallery->id) }}" method="POST" class="d-inline">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-sm btn-danger" onclick="return confirm('Hapus foto galeri ini?')">Hapus</button>
                                </form>
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
@endsection
@section('scripts')
<script>
    $(document).ready(function() {
        $('#table_galleries').DataTable({ pageLength: 5 });
    });
</script>
@endsection
