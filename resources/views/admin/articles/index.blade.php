@extends('admin.template')
@section('content')
<div class="main-content">
    <div class="container py-4">
        <div class="d-flex justify-content-between align-items-center mb-3">
            <h3>Data Artikel / Berita</h3>
            <div>
                <a href="{{ route('articles.create') }}" class="btn btn-primary">Tambah Artikel</a>
                <a href="{{ route('articles.pdf') }}" class="btn btn-danger" target="_blank">Cetak PDF</a>
            </div>
        </div>

        @if (session('success'))
            <div class="alert alert-success">{{ session('success') }}</div>
        @endif

        <div class="card shadow-sm">
            <div class="card-body">
                <table class="table table-bordered align-middle" id="table_articles">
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
                                    <span class="text-muted small">No Image</span>
                                @endif
                            </td>
                            <td>{{ $article->title }}</td>
                            <td>{{ $article->category ?? '-' }}</td>
                            <td><span class="badge bg-{{ $article->status === 'published' ? 'success' : 'secondary' }}">{{ $article->status }}</span></td>
                            <td>{{ Str::limit($article->content, 80) }}</td>
                            <td>
                                <a href="{{ route('articles.edit', $article->id) }}" class="btn btn-sm btn-warning">Edit</a>
                                <form action="{{ route('articles.destroy', $article->id) }}" method="POST" class="d-inline">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-sm btn-danger" onclick="return confirm('Hapus artikel ini?')">Hapus</button>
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
