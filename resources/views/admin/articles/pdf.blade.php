<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Laporan Artikel / Berita</title>
</head>
<body>
    <h2>Laporan Data Artikel / Berita</h2>
    <table border="1" cellpadding="8" cellspacing="0" width="100%">
        <thead>
            <tr>
                <th>No</th>
                <th>Judul</th>
                <th>Kategori</th>
                <th>Status</th>
                <th>Isi</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($articles as $article)
                <tr>
                    <td style="text-align: center;">{{ $loop->iteration }}</td>
                    <td>{{ $article->title }}</td>
                    <td>{{ $article->category ?? '-' }}</td>
                    <td>{{ $article->status }}</td>
                    <td>{{ $article->content }}</td>
                </tr>
            @endforeach
        </tbody>
    </table>
</body>
</html>
