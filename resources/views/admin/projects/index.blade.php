@extends('admin.template')
@section('content')
<style>
    #table_project_wrapper {
        padding: 1rem;
    }
    #table_project_wrapper > .row:first-child {
        padding-bottom: 1rem;
        margin-bottom: 1rem;
        border-bottom: 1px solid #dee2e6;
    }
    #table_project_wrapper > .row:last-child {
        padding-top: 1rem;
        margin-top: 0.5rem;
        border-top: 1px solid #dee2e6;
    }
    #table_project thead th {
        border-bottom: 2px solid #343a40 !important;
    }
    #table_project th, #table_project td {
        vertical-align: middle;
    }
    #table_project th:nth-child(1), #table_project td:nth-child(1) {
        width: 50px;
        text-align: center;
    }
    #table_project th:nth-child(2), #table_project td:nth-child(2) {
        width: 110px;
    }
    #table_project th:nth-child(3), #table_project td:nth-child(3) {
        width: 150px;
    }
    #table_project th:nth-child(4), #table_project td:nth-child(4) {
        width: 150px;
    }
    #table_project th:nth-child(6), #table_project td:nth-child(6) {
        width: 110px;
    }
    #table_project th:nth-child(7), #table_project td:nth-child(7) {
        width: 130px;
        text-align: center;
    }
    #table_project {
    border-collapse: collapse;
    }
    #table_project th,
    #table_project td {
        border: 1px solid #dee2e6 !important;
    }
</style>
<div class="main-content">
    <div class="container py-4">
        <div class="container-fluid">
            <div class="d-flex justify-content-between mb-3 py-3">
            <h3>Data Projects</h3>    
            <header class="justify-content-end">
                <a href="{{ route('project.create') }}" class="btn btn-primary">Tambah Project</a>
                <a href="{{ route('project.pdf') }}" class="btn btn-danger" target="_blank">Cetak PDF</a>
            </header>
                
          </div>      
        </div>
        @if (session('success'))
            <div class="alert alert-success">
                {{ session('success') }}
            </div>
        @endif
        <div class="card shadow-sm">
            <div class="card-body">
                <table class="table table-bordered" id="table_project">
                    <thead>
                        <tr>
                            <th>NO</th>
                            <th>Images</th>
                            <th>Title</th>
                            <th>Teknologi</th>
                            <th>Description</th>
                            <th>Status</th>
                            <th>Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($projects as $project)
                        <tr>
                            <td>{{ $loop->iteration }}</td>
                            <td>
                                @if ($project->image && file_exists(public_path('images/' . $project->image)))
                                    <img src="{{ asset('images/' . rawurlencode($project->image)) }}" alt="{{ $project->title }}" class="img-thumbnail" style="width: 90px; height: 70px; object-fit: cover;">
                                @else
                                    <div class="d-flex align-items-center justify-content-center bg-light text-secondary" style="width: 90px; height: 70px; font-size: 0.8rem;">
                                        No Image
                                    </div>
                                @endif
                            </td>
                            <td>{{ $project->title }}</td>
                            <td>{{ $project->teknologi }}</td>
                            <td>{{ $project->description }}</td>
                            <td>{{ $project->status }}</td>
                            <td>
                                <a href="{{ route('project.edit', $project->id) }}" class="btn btn-sm btn-warning">Edit</a>
                                <form action="{{ route('project.destroy', $project->id) }}" method="POST" style="display: inline-block;">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-sm btn-danger" onclick="return confirm('Apakah Anda yakin ingin menghapus project ini?')">Hapus</button>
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
    $('#table_project').DataTable({
        pageLength: 5,
        lengthMenu: [5, 10, 25, 50],
        language: {
            search: "Search:",
            paginate: {
                previous: "‹",
                next: "›"
            }
        }
    });
});
</script>
@endsection