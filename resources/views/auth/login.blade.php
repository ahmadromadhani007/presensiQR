<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Masuk Sistem - Presensi Perkuliahan QR ITS Mandala</title>

    <link rel="icon" type="image/png" href="{{ asset('assets/media/logos/favicon.png') }}?v=2" />
    <link rel="stylesheet" href="https://fonts.googleapis.com/css?family=Poppins:300,400,500,600,700" />
    <link href="{{ asset('assets/plugins/global/plugins.bundle.css') }}" rel="stylesheet" type="text/css" />
    <link href="{{ asset('assets/css/style.bundle.css') }}" rel="stylesheet" type="text/css" />
</head>

<body id="kt_body" class="bg-dark">
    <div class="d-flex flex-column flex-root">
        <div class="d-flex flex-column flex-column-fluid bgi-position-y-bottom position-x-center bgi-no-repeat bgi-size-contain bgi-attachment-fixed"
            style="background-image: url({{ asset('assets/media/illustrations/sketchy-1/14-dark.png') }})">

            <div class="d-flex flex-center flex-column flex-column-fluid p-10 pb-lg-20">
                <!-- Logo ITS Mandala Center -->
                <a href="{{ route('landing') }}"
                    class="d-flex flex-column align-items-center text-decoration-none mb-10">
                    <img alt="Logo ITS Mandala" src="{{ asset('assets/media/logos/favicon.png') }}"
                        class="h-70px mb-4" />
                    <span class="fs-2 fw-bolder text-white lh-1">PRESENSI<span class="text-danger">QR</span></span>
                    <span class="fs-7 fw-semibold text-gray-500 mt-1">Institut Teknologi dan Sains Mandala</span>
                </a>

                <div class="w-lg-500px bg-body rounded shadow-sm p-10 p-lg-15 mx-auto">
                    <form class="form w-100" method="POST" action="{{ route('login.post') }}">
                        @csrf

                        <div class="text-center mb-10">
                            <h1 class="text-dark mb-3">Masuk ke Sistem Presensi</h1>
                            <div class="text-gray-400 fw-bold fs-5">
                                Gunakan Email atau NIM / NIDN Anda
                            </div>
                        </div>

                        @if ($errors->any())
                            <div class="alert alert-danger d-flex align-items-center p-4 mb-8">
                                <span class="fw-bold fs-6">{{ $errors->first() }}</span>
                            </div>
                        @endif

                        <div class="fv-row mb-8">
                            <label class="form-label fs-6 fw-bolder text-dark">Email / NIM / NIDN</label>
                            <input
                                class="form-control form-control-lg form-control-solid @error('login') is-invalid @enderror"
                                type="text" name="login" value="{{ old('login') }}"
                                placeholder="Contoh: 21051204001 atau dosen@kampus.ac.id" required autofocus />
                        </div>

                        <div class="fv-row mb-10">
                            <label class="form-label fw-bolder text-dark fs-6 mb-2">Password</label>
                            <input class="form-control form-control-lg form-control-solid" type="password"
                                name="password" placeholder="••••••••" required />
                        </div>

                        <div class="text-center">
                            <button type="submit" class="btn btn-lg btn-primary w-100 mb-5">
                                <span class="indicator-label">Masuk</span>
                            </button>
                            <a href="{{ route('landing') }}" class="text-muted text-hover-primary fw-bold fs-6">
                                ← Kembali ke Beranda
                            </a>
                        </div>
                    </form>
                </div>
            </div>

        </div>
    </div>

    <script src="{{ asset('assets/plugins/global/plugins.bundle.js') }}"></script>
    <script src="{{ asset('assets/js/scripts.bundle.js') }}"></script>
</body>

</html>
