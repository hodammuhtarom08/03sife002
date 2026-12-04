@extends('admin.template')
@section('content')
<style>
    #table_galleries_wrapper {
        padding: 1rem;
    }
    #table_galleries_wrapper > .row:first-child {
        padding-bottom: 1rem;
        margin-bottom: 1rem;
        border-bottom: 1px solid #dee2e6;
    }
    #table_galleries_wrapper > .row:last-child {
        padding-top: 1rem;
        margin-top: 0.5rem;
        border-top: 1px solid #dee2e6;
    }
    #table_galleries {
        border-collapse: collapse;
    }
    #table_galleries thead th {
        border-bottom: 2px solid #343a40 !important;
    }
    #table_galleries th,
    #table_galleries td {
        vertical-align: middle;
        border: 1px solid #dee2e6 !important;
    }
    #table_galleries th:nth-child(1),
    #table_galleries td:nth-child(1) {
        width: 50px;
        text-align: center;
    }
    #table_galleries th:nth-child(2),
    #table_galleries td:nth-child(2) {
        width: 110px;
    }
    #table_galleries th:nth-child(3),
    #table_galleries td:nth-child(3) {
        width: 170px;
    }
    #table_galleries th:nth-child(4),
    #table_galleries td:nth-child(4) {
        width: 130px;
    }
    #table_galleries th:nth-child(6),
    #table_galleries td:nth-child(6) {
        width: 140px;
        text-align: center;
        white-space: nowrap;
    }
</style>
<div class="main-content">
    <div class="container py-4">
        <div class="container-fluid">
            <div class="d-flex justify-content-between mb-3 py-3">
                <h3>Data Galeri</h3>
                <header class="justify-content-end">
                    <a href="{{ route('galleries.create') }}" class="btn btn-primary">Tambah Foto Galeri</a>
                </header>
            </div>
        </div>

        @if (session('success'))
            <div class="alert alert-success">{{ session('success') }}</div>
        @endif

        <div class="card shadow-sm">
            <div class="card-body">
                <table class="table table-bordered" id="table_galleries">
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
                                    <div class="d-flex align-items-center justify-content-center bg-light text-secondary" style="width: 90px; height: 70px; font-size: 0.8rem;">
                                        No Image
                                    </div>
                                @endif
                            </td>
                            <td>{{ $gallery->title }}</td>
                            <td>{{ $gallery->category ?? '-' }}</td>
                            <td>{{ Str::limit($gallery->description ?? '-', 80) }}</td>
                            <td>
                                <a href="{{ route('galleries.edit', $gallery->id) }}" class="btn btn-sm btn-warning">Edit</a>
                                <form action="{{ route('galleries.destroy', $gallery->id) }}" method="POST" style="display: inline-block;">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-sm btn-danger" onclick="return confirm('Apakah Anda yakin ingin menghapus foto galeri ini?')">Hapus</button>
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
