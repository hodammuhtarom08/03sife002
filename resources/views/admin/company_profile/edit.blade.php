@extends('admin.template')
@section('content')
<div class="mt-3">
    <div class="card shadow-sm">
        <div class="card-body">
            <h3>Edit Profil Perusahaan</h3>
            @if ($errors->any())
                <div class="alert alert-danger">
                    <ul class="mb-0">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif
            <form action="{{ route('company-profile.update', $profile->id) }}" method="POST" enctype="multipart/form-data">
                @csrf
                @method('PUT')
                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label for="company_name" class="form-label">Nama Perusahaan</label>
                        <input type="text" class="form-control" name="company_name" id="company_name" value="{{ old('company_name', $profile->company_name) }}" required>
                    </div>
                    <div class="col-md-6 mb-3">
                        <label for="tagline" class="form-label">Tagline</label>
                        <input type="text" class="form-control" name="tagline" id="tagline" value="{{ old('tagline', $profile->tagline) }}">
                    </div>
                    <div class="col-md-6 mb-3">
                        <label for="email" class="form-label">Email</label>
                        <input type="email" class="form-control" name="email" id="email" value="{{ old('email', $profile->email) }}">
                    </div>
                    <div class="col-md-6 mb-3">
                        <label for="phone" class="form-label">Telepon</label>
                        <input type="text" class="form-control" name="phone" id="phone" value="{{ old('phone', $profile->phone) }}">
                    </div>
                    <div class="col-md-6 mb-3">
                        <label for="address" class="form-label">Alamat</label>
                        <input type="text" class="form-control" name="address" id="address" value="{{ old('address', $profile->address) }}">
                    </div>
                    <div class="col-md-6 mb-3">
                        <label for="logo" class="form-label">Logo (Kosongkan jika tidak diubah)</label>
                        <input type="file" class="form-control" id="logo" name="logo" accept="image/*">
                    </div>
                    <div class="col-md-12 mb-3">
                        <label for="description" class="form-label">Deskripsi Perusahaan</label>
                        <textarea class="form-control" id="description" name="description" rows="3" required>{{ old('description', $profile->description) }}</textarea>
                    </div>
                    <div class="col-md-6 mb-3">
                        <label for="vision" class="form-label">Visi</label>
                        <textarea class="form-control" id="vision" name="vision" rows="3">{{ old('vision', $profile->vision) }}</textarea>
                    </div>
                    <div class="col-md-6 mb-3">
                        <label for="mission" class="form-label">Misi</label>
                        <textarea class="form-control" id="mission" name="mission" rows="3">{{ old('mission', $profile->mission) }}</textarea>
                    </div>
                    <div class="col-md-12">
                        <button type="submit" class="btn btn-primary">Update</button>
                        <a href="{{ route('company-profile.index') }}" class="btn btn-danger">Batal</a>
                    </div>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
