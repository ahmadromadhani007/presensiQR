@extends('layouts.app')

@section('title', 'Dashboard')
@section('page-title', 'Dashboard')

@section('breadcrumb')
    <li class="breadcrumb-item text-muted">
        <a href="{{ url('/') }}" class="text-muted text-hover-primary">Home</a>
    </li>
    <li class="breadcrumb-item">
        <span class="bullet bg-gray-200 w-5px h-2px"></span>
    </li>
    <li class="breadcrumb-item text-dark">Dashboard</li>
@endsection

@section('content')
    <div class="card card-flush">
        <div class="card-header pt-5">
            <h3 class="card-title align-items-start flex-column">
                <span class="card-label fw-bolder text-dark">Selamat Datang</span>
                <span class="text-muted mt-1 fw-bold fs-7">Area konten utama siap digunakan</span>
            </h3>
        </div>
        <div class="card-body pt-5">
            <p class="text-gray-700 fs-6 mb-0">
                Silakan isi halaman ini dengan tabel, form, atau statistik sesuai kebutuhan aplikasi Anda.
            </p>
        </div>
    </div>
@endsection
