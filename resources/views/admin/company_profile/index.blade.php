@extends('admin.template')
@section('content')
<div class="main-content">
    <div class="container py-4">
        <div class="d-flex justify-content-between align-items-center mb-3">
            <h3>Profil Perusahaan</h3>
            <a href="{{ route('company-profile.create') }}" class="btn btn-primary">Tambah Profil Perusahaan</a>
        </div>

        @if (session('success'))
            <div class="alert alert-success">{{ session('success') }}</div>
        @endif

        <div class="card shadow-sm">
            <div class="card-body">
                <table class="table table-bordered align-middle" id="table_company_profile">
                    <thead>
                        <tr>
                            <th>NO</th>
                            <th>Logo</th>
                            <th>Nama Perusahaan</th>
                            <th>Tagline</th>
                            <th>Email</th>
                            <th>Telepon</th>
                            <th>Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($profiles as $profile)
                        <tr>
                            <td>{{ $loop->iteration }}</td>
                            <td>
                                @if ($profile->logo && file_exists(public_path('images/' . $profile->logo)))
                                    <img src="{{ asset('images/' . rawurlencode($profile->logo)) }}" alt="{{ $profile->company_name }}" class="img-thumbnail" style="width: 90px; height: 70px; object-fit: contain;">
                                @else
                                    <span class="text-muted small">No Logo</span>
                                @endif
                            </td>
                            <td>{{ $profile->company_name }}</td>
                            <td>{{ $profile->tagline ?? '-' }}</td>
                            <td>{{ $profile->email ?? '-' }}</td>
                            <td>{{ $profile->phone ?? '-' }}</td>
                            <td>
                                <a href="{{ route('company-profile.edit', $profile->id) }}" class="btn btn-sm btn-warning">Edit</a>
                                <form action="{{ route('company-profile.destroy', $profile->id) }}" method="POST" class="d-inline">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-sm btn-danger" onclick="return confirm('Hapus profil perusahaan ini?')">Hapus</button>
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
        $('#table_company_profile').DataTable({ pageLength: 5 });
    });
</script>
@endsection
