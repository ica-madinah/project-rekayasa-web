@extends('layouts.app')

@section('title', 'Profile')

@section('content')
<div class="container my-4">
    <div class="row justify-content-center">
        <div class="col-md-6">
            <div class="card shadow-sm border p-4 text-center">
                <div class="d-flex justify-content-center mb-3">
                    <img src="{{ asset('img/foto.jpeg') }}" 
                         alt="Foto Profile" 
                         class="rounded-circle img-thumbnail"
                         style="width: 120px; height: 120px; object-fit: cover;">
                </div>

                <h5 class="fw-bold mb-3">Profile Mahasiswa</h5>

                <div class="text-center">
                    <p class="mb-1"><strong>Nama:</strong> {{ $mahasiswa['nama'] ?? 'Afif Dwi' }}</p>
                    <p class="mb-1"><strong>NIM:</strong> {{ $mahasiswa['nim'] ?? '123456789' }}</p>
                    <p class="mb-1"><strong>Jurusan:</strong> {{ $mahasiswa['prodi'] ?? 'Sistem Informasi' }}</p>
                    <p class="mb-0"><strong>Email:</strong> {{ $mahasiswa['kampus'] ?? 'Universitas Pamulang' }}</p>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection