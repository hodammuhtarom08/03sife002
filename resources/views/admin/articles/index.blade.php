@extends('admin.template')
@section('content')
<style>
    #table_articles_wrapper {
        padding: 1rem;
    }
    #table_articles_wrapper > .row:first-child {
        padding-bottom: 1rem;
        margin-bottom: 1rem;
        border-bottom: 1px solid #dee2e6;
    }
    #table_articles_wrapper > .row:last-child {
        padding-top: 1rem;
        margin-top: 0.5rem;
        border-top: 1px solid #dee2e6;
    }
    #table_articles {
        border-collapse: collapse;
    }
    #table_articles thead th {
        border-bottom: 2px solid #343a40 !important;
    }
    #table_articles th,
    #table_articles td {
        vertical-align: middle;
        border: 1px solid #dee2e6 !important;
    }
    #table_articles th:nth-child(1),
    #table_articles td:nth-child(1) {
        width: 50px;
        text-align: center;
    }
    #table_articles th:nth-child(2),
    #table_articles td:nth-child(2) {
        width: 110px;
    }
    #table_articles th:nth-child(3),
    #table_articles td:nth-child(3) {
        width: 170px;
    }
    #table_articles th:nth-child(4),
    #table_articles td:nth-child(4) {
        width: 130px;
    }
    #table_articles th:nth-child(5),
    #table_articles td:nth-child(5) {
        width: 110px;
        text-align: center;
    }
    #table_articles th:nth-child(7),
    #table_articles td:nth-child(7) {
        width: 140px;
        text-align: center;
        white-space: nowrap;
    }
</style>
<div class="main-content">
    <div class="container py-4">
        <div class="container-fluid">
            <div class="d-flex justify-content-between mb-3 py-3">
                <h3>Data Artikel / Berita</h3>
                <header class="justify-content-end">
                    <a href="{{ route('articles.create') }}" class="btn btn-primary">Tambah Artikel</a>
                    <a href="{{ route('articles.pdf') }}" class="btn btn-danger" target="_blank">Cetak PDF</a>
                </header>
            </div>
        </div>

        @if (session('success'))
            <div class="alert alert-success">{{ session('success') }}</div>
        @endif

        <div class="card shadow-sm">
            <div class="card-body">
                <table class="table table-bordered" id="table_articles">
                    <thead>
                        <tr>
                            <th>NO</th>
                            <th>Gambar</th>
                            <th>Judul</th>
                            <th>Kategori</th>
                            <th>Status</th>
                            <th>Isi</th>
                            <th>Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($articles as $article)
                        <tr>
                            <td>{{ $loop->iteration }}</td>
                            <td>
                                @if ($article->image && file_exists(public_path('images/' . $article->image)))
                                    <img src="{{ asset('images/' . rawurlencode($article->image)) }}" alt="{{ $article->title }}" class="img-thumbnail" style="width: 90px; height: 70px; object-fit: cover;">
                                @else
                                    <div class="d-flex align-items-center justify-content-center bg-light text-secondary" style="width: 90px; height: 70px; font-size: 0.8rem;">
                                        No Image
                                    </div>
                                @endif
                            </td>
                            <td>{{ $article->title }}</td>
                            <td>{{ $article->category ?? '-' }}</td>
                            <td><span class="badge bg-{{ $article->status === 'published' ? 'success' : 'secondary' }}">{{ $article->status }}</span></td>
                            <td>{{ Str::limit($article->content, 80) }}</td>
                            <td>
                                <a href="{{ route('articles.edit', $article->id) }}" class="btn btn-sm btn-warning">Edit</a>
                                <form action="{{ route('articles.destroy', $article->id) }}" method="POST" style="display: inline-block;">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-sm btn-danger" onclick="return confirm('Apakah Anda yakin ingin menghapus artikel ini?')">Hapus</button>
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
        $('#table_articles').DataTable({ pageLength: 5 });
    });
</script>
@endsection
