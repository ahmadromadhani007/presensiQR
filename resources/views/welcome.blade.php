<!DOCTYPE html>
<html lang="id">
<!--begin::Head-->

<head>
    <base href="">
    <title>Sistem Presensi Perkuliahan QR Code</title>
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <meta charset="utf-8" />
    <link rel="shortcut icon" href="{{ asset('assets/media/logos/favicon.png') }}" />
    <!--begin::Fonts-->
    <link rel="stylesheet" href="https://fonts.googleapis.com/css?family=Poppins:300,400,500,600,700" />
    <!--end::Fonts-->
    <!--begin::Global Stylesheets Bundle(used by all pages)-->
    <link href="{{ asset('assets/plugins/global/plugins.bundle.css') }}" rel="stylesheet" type="text/css" />
    <link href="{{ asset('assets/css/style.bundle.css') }}" rel="stylesheet" type="text/css" />
    <!--end::Global Stylesheets Bundle-->
</head>
<!--end::Head-->
<!--begin::Body-->

<body id="kt_body" data-bs-spy="scroll" data-bs-target="#kt_landing_menu" data-bs-offset="200"
    class="bg-white position-relative">
    <!--begin::Main-->
    <div class="d-flex flex-column flex-root">
        <!--begin::Header Section-->
        <div class="mb-0" id="home">
            <!--begin::Wrapper-->
            <div class="bgi-no-repeat bgi-size-contain bgi-position-x-center bgi-position-y-bottom landing-dark-bg"
                style="background-image: url({{ asset('assets/media/svg/illustrations/landing.svg') }})">
                <!--begin::Header-->
                <div class="landing-header" data-kt-sticky="true" data-kt-sticky-name="landing-header"
                    data-kt-sticky-offset="{default: '200px', lg: '300px'}">
                    <!--begin::Container-->
                    <div class="container">
                        <!--begin::Wrapper-->
                        <div class="d-flex align-items-center justify-content-between">
                            <!--begin::Logo-->
                            <div class="d-flex align-items-center flex-equal">
                                <!--begin::Mobile menu toggle-->
                                <button class="btn btn-icon btn-active-color-primary me-3 d-flex d-lg-none"
                                    id="kt_landing_menu_toggle">
                                    <span class="svg-icon svg-icon-2hx">
                                        <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24"
                                            viewBox="0 0 24 24" fill="none">
                                            <path
                                                d="M21 7H3C2.4 7 2 6.6 2 6V4C2 3.4 2.4 3 3 3H21C21.6 3 22 3.4 22 4V6C22 6.6 21.6 7 21 7Z"
                                                fill="black" />
                                            <path opacity="0.3"
                                                d="M21 14H3C2.4 14 2 13.6 2 13V11C2 10.4 2.4 10 3 10H21C21.6 10 22 10.4 22 11V13C22 13.6 21.6 14 21 14ZM22 20V18C22 17.4 21.6 17 21 17H3C2.4 17 2 17.4 2 18V20C2 20.6 2.4 21 3 21H21C21.6 21 22 20.6 22 20Z"
                                                fill="black" />
                                        </svg>
                                    </span>
                                </button>
                                <!--end::Mobile menu toggle-->
                                <!--begin::Logo image-->
                                <a href="{{ url('/') }}" class="d-flex align-items-center text-decoration-none">
                                    <div class="symbol symbol-35px me-3">
                                        <span class="symbol-label bg-primary">
                                            <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20"
                                                viewBox="0 0 24 24" fill="none">
                                                <path
                                                    d="M3 3H10V10H3V3ZM5 5V8H8V5H5ZM14 3H21V10H14V3ZM16 5V8H19V5H16ZM3 14H10V21H3V14ZM5 16V19H8V16H5ZM14 14H16V16H14V14ZM18 14H21V16H18V14ZM16 16H18V18H16V16ZM14 18H16V21H14V18ZM18 18H21V21H18V18Z"
                                                    fill="white" />
                                            </svg>
                                        </span>
                                    </div>
                                    <div class="d-flex flex-column">
                                        <span class="fs-4 fw-bolder text-white logo-default lh-1">PRESENSI<span
                                                class="text-primary">QR</span></span>
                                        <span class="fs-4 fw-bolder text-dark logo-sticky lh-1">PRESENSI<span
                                                class="text-primary">QR</span></span>
                                        <span class="fs-8 fw-semibold text-gray-500 mt-1">ITS Mandala</span>
                                    </div>
                                </a>
                                <!--end::Logo image-->
                            </div>
                            <!--end::Logo-->
                            <!--begin::Menu wrapper-->
                            <div class="d-lg-block" id="kt_header_nav_wrapper">
                                <div class="d-lg-block p-5 p-lg-0" data-kt-drawer="true"
                                    data-kt-drawer-name="landing-menu"
                                    data-kt-drawer-activate="{default: true, lg: false}" data-kt-drawer-overlay="true"
                                    data-kt-drawer-width="200px" data-kt-drawer-direction="start"
                                    data-kt-drawer-toggle="#kt_landing_menu_toggle" data-kt-swapper="true"
                                    data-kt-swapper-mode="prepend"
                                    data-kt-swapper-parent="{default: '#kt_body', lg: '#kt_header_nav_wrapper'}">
                                    <!--begin::Menu-->
                                    <div class="menu menu-column flex-nowrap menu-rounded menu-lg-row menu-title-gray-500 menu-state-title-primary nav nav-flush fs-5 fw-bold"
                                        id="kt_landing_menu">
                                        <!--begin::Menu item-->
                                        <div class="menu-item">
                                            <a class="menu-link nav-link active py-3 px-4 px-xxl-6" href="#kt_body"
                                                data-kt-scroll-toggle="true" data-kt-drawer-dismiss="true">Beranda</a>
                                        </div>
                                        <!--end::Menu item-->
                                        <!--begin::Menu item-->
                                        <div class="menu-item">
                                            <a class="menu-link nav-link py-3 px-4 px-xxl-6" href="#cara-kerja"
                                                data-kt-scroll-toggle="true" data-kt-drawer-dismiss="true">Cara
                                                Kerja</a>
                                        </div>
                                        <!--end::Menu item-->
                                        <!--begin::Menu item-->
                                        <div class="menu-item">
                                            <a class="menu-link nav-link py-3 px-4 px-xxl-6" href="#keunggulan"
                                                data-kt-scroll-toggle="true" data-kt-drawer-dismiss="true">Keamanan &
                                                Fitur</a>
                                        </div>
                                        <!--end::Menu item-->
                                    </div>
                                    <!--end::Menu-->
                                </div>
                            </div>
                            <!--end::Menu wrapper-->
                            <!--begin::Toolbar-->
                            <div class="flex-equal text-end ms-1">
                                @auth
                                    <a href="{{ url('/dashboard') }}" class="btn btn-primary">Ke Dashboard</a>
                                @else
                                    <a href="{{ url('/dashboard') }}" class="btn btn-success">Masuk Sistem</a>
                                @endauth
                            </div>
                            <!--end::Toolbar-->
                        </div>
                        <!--end::Wrapper-->
                    </div>
                    <!--end::Container-->
                </div>
                <!--end::Header-->
                <!--begin::Landing hero-->
                <div class="d-flex flex-column flex-center w-100 min-h-350px min-h-lg-500px px-9">
                    <!--begin::Heading-->
                    <div class="text-center mb-5 mb-lg-10 py-10 py-lg-20">
                        <!--begin::Title-->
                        <h1 class="text-white lh-base fw-bolder fs-2x fs-lg-3x mb-10">Sistem Presensi Perkuliahan
                            <br />Berbasis
                            <span
                                style="background: linear-gradient(to right, #12CE5D 0%, #FFD80C 100%);-webkit-background-clip: text;-webkit-text-fill-color: transparent;">
                                <span>Dynamic QR & Geofencing</span>
                            </span>
                        </h1>
                        <!--end::Title-->
                        <p class="text-gray-400 fs-4 fw-semibold mb-12">
                            Catat kehadiran kelas secara real-time, akurat, dan bebas titip absen dengan token QR yang
                            berganti otomatis setiap beberapa detik.
                        </p>
                        <!--begin::Action-->
                        <div class="d-flex justify-content-center gap-4">
                            <a href="{{ url('/dashboard') }}" class="btn btn-primary btn-lg px-8">Mulai Presensi</a>
                            <a href="#cara-kerja" class="btn btn-outline btn-outline-white btn-lg px-8"
                                data-kt-scroll-toggle="true">Pelajari Alur</a>
                        </div>
                        <!--end::Action-->
                    </div>
                    <!--end::Heading-->
                </div>
                <!--end::Landing hero-->
            </div>
            <!--end::Wrapper-->
            <!--begin::Curve bottom-->
            <div class="landing-curve landing-dark-color mb-10 mb-lg-20">
                <svg viewBox="15 12 1470 48" fill="none" xmlns="http://www.w3.org/2000/svg">
                    <path
                        d="M0 11C3.93573 11.3356 7.85984 11.6689 11.7725 12H1488.16C1492.1 11.6689 1496.04 11.3356 1500 11V12H1488.16C913.668 60.3476 586.282 60.6117 11.7725 12H0V11Z"
                        fill="currentColor"></path>
                </svg>
            </div>
            <!--end::Curve bottom-->
        </div>
        <!--end::Header Section-->

        <!--begin::How It Works Section-->
        <div class="mb-10 mb-lg-20 z-index-2">
            <!--begin::Container-->
            <div class="container">
                <!--begin::Heading-->
                <div class="text-center mb-17">
                    <!--begin::Title-->
                    <h3 class="fs-2hx text-dark mb-5" id="cara-kerja"
                        data-kt-scroll-offset="{default: 100, lg: 150}">Cara Kerja Presensi QR</h3>
                    <!--end::Title-->
                    <!--begin::Text-->
                    <div class="fs-5 text-muted fw-bold">Tiga langkah cepat untuk mencatat kehadiran mahasiswa di dalam
                        kelas</div>
                    <!--end::Text-->
                </div>
                <!--end::Heading-->
                <!--begin::Row-->
                <div class="row w-100 gy-10 mb-md-10">
                    <!--begin::Col-->
                    <div class="col-md-4 px-5">
                        <div class="text-center mb-10 mb-md-0">
                            <img src="{{ asset('assets/media/illustrations/sketchy-1/2.png') }}" class="mh-125px mb-9"
                                alt="" />
                            <div class="d-flex flex-center mb-5">
                                <span class="badge badge-circle badge-light-success fw-bolder p-5 me-3 fs-3">1</span>
                                <div class="fs-5 fs-lg-3 fw-bolder text-dark">Dosen Buka Sesi</div>
                            </div>
                            <div class="fw-bold fs-6 fs-lg-5 text-muted">
                                Dosen memilih jadwal mata kuliah dan menampilkan QR Code dinamis di layar proyektor
                                kelas.
                            </div>
                        </div>
                    </div>
                    <!--end::Col-->
                    <!--begin::Col-->
                    <div class="col-md-4 px-5">
                        <div class="text-center mb-10 mb-md-0">
                            <img src="{{ asset('assets/media/illustrations/sketchy-1/8.png') }}" class="mh-125px mb-9"
                                alt="" />
                            <div class="d-flex flex-center mb-5">
                                <span class="badge badge-circle badge-light-success fw-bolder p-5 me-3 fs-3">2</span>
                                <div class="fs-5 fs-lg-3 fw-bolder text-dark">Mahasiswa Scan QR</div>
                            </div>
                            <div class="fw-bold fs-6 fs-lg-5 text-muted">
                                Mahasiswa memindai QR Code melalui kamera perangkat mereka langsung dari browser tanpa
                                aplikasi tambahan.
                            </div>
                        </div>
                    </div>
                    <!--end::Col-->
                    <!--begin::Col-->
                    <div class="col-md-4 px-5">
                        <div class="text-center mb-10 mb-md-0">
                            <img src="{{ asset('assets/media/illustrations/sketchy-1/12.png') }}"
                                class="mh-125px mb-9" alt="" />
                            <div class="d-flex flex-center mb-5">
                                <span class="badge badge-circle badge-light-success fw-bolder p-5 me-3 fs-3">3</span>
                                <div class="fs-5 fs-lg-3 fw-bolder text-dark">Validasi Otomatis</div>
                            </div>
                            <div class="fw-bold fs-6 fs-lg-5 text-muted">
                                Database memverifikasi token aktif, radius lokasi GPS kelas, dan identitas perangkat
                                sebelum menyimpan presensi.
                            </div>
                        </div>
                    </div>
                    <!--end::Col-->
                </div>
                <!--end::Row-->
            </div>
            <!--end::Container-->
        </div>
        <!--end::How It Works Section-->

        <!--begin::Security & Features Section-->
        <div class="mt-sm-n10">
            <!--begin::Curve top-->
            <div class="landing-curve landing-dark-color">
                <svg viewBox="15 -1 1470 48" fill="none" xmlns="http://www.w3.org/2000/svg">
                    <path
                        d="M1 48C4.93573 47.6644 8.85984 47.3311 12.7725 47H1489.16C1493.1 47.3311 1497.04 47.6644 1501 48V47H1489.16C914.668 -1.34764 587.282 -1.61174 12.7725 47H1V48Z"
                        fill="currentColor"></path>
                </svg>
            </div>
            <!--end::Curve top-->
            <!--begin::Wrapper-->
            <div class="pb-15 pt-18 landing-dark-bg">
                <!--begin::Container-->
                <div class="container">
                    <!--begin::Heading-->
                    <div class="text-center mt-10 mb-18" id="keunggulan"
                        data-kt-scroll-offset="{default: 100, lg: 150}">
                        <h3 class="fs-2hx text-white fw-bolder mb-5">Lapisan Keamanan Presensi</h3>
                        <div class="fs-5 text-gray-600 fw-bold">Dirancang untuk mencegah kecurangan titip absen dan
                            manipulasi lokasi</div>
                    </div>
                    <!--end::Heading-->
                    <!--begin::Statistics-->
                    <div class="d-flex flex-center">
                        <div class="d-flex flex-wrap flex-center justify-content-lg-between mb-10 mx-auto w-xl-900px">
                            <!--begin::Item 1-->
                            <div class="d-flex flex-column flex-center h-200px w-200px h-lg-250px w-lg-250px m-3 bgi-no-repeat bgi-position-center bgi-size-contain"
                                style="background-image: url('{{ asset('assets/media/svg/misc/octagon.svg') }}')">
                                <span class="svg-icon svg-icon-2tx svg-icon-success mb-3">
                                    <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24"
                                        viewBox="0 0 24 24" fill="none">
                                        <rect x="2" y="2" width="9" height="9" rx="2"
                                            fill="currentColor" />
                                        <rect opacity="0.3" x="13" y="2" width="9" height="9"
                                            rx="2" fill="currentColor" />
                                        <rect opacity="0.3" x="13" y="13" width="9" height="9"
                                            rx="2" fill="currentColor" />
                                        <rect opacity="0.3" x="2" y="13" width="9" height="9"
                                            rx="2" fill="currentColor" />
                                    </svg>
                                </span>
                                <div class="text-center px-4">
                                    <div class="fs-2 fw-bolder text-white mb-1">15 Detik</div>
                                    <span class="text-gray-500 fw-bold fs-6">Rotasi Token QR</span>
                                </div>
                            </div>
                            <!--end::Item 1-->
                            <!--begin::Item 2-->
                            <div class="d-flex flex-column flex-center h-200px w-200px h-lg-250px w-lg-250px m-3 bgi-no-repeat bgi-position-center bgi-size-contain"
                                style="background-image: url('{{ asset('assets/media/svg/misc/octagon.svg') }}')">
                                <span class="svg-icon svg-icon-2tx svg-icon-primary mb-3">
                                    <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24"
                                        viewBox="0 0 24 24" fill="none">
                                        <path opacity="0.3"
                                            d="M18.0624 15.3453L13.1624 20.7453C12.5624 21.4453 11.5624 21.4453 10.9624 20.7453L6.06242 15.3453C4.56242 13.6453 3.76242 11.4453 4.06242 8.94534C4.56242 5.34534 7.46242 2.44534 11.0624 2.04534C15.8624 1.54534 19.9624 5.24534 19.9624 9.94534C20.0624 12.0453 19.2624 13.9453 18.0624 15.3453Z"
                                            fill="currentColor" />
                                        <path
                                            d="M12.0624 13.0453C13.7193 13.0453 15.0624 11.7022 15.0624 10.0453C15.0624 8.38849 13.7193 7.04535 12.0624 7.04535C10.4056 7.04535 9.06241 8.38849 9.06241 10.0453C9.06241 11.7022 10.4056 13.0453 12.0624 13.0453Z"
                                            fill="currentColor" />
                                    </svg>
                                </span>
                                <div class="text-center px-4">
                                    <div class="fs-2 fw-bolder text-white mb-1">Geofencing</div>
                                    <span class="text-gray-500 fw-bold fs-6">Validasi Radius GPS</span>
                                </div>
                            </div>
                            <!--end::Item 2-->
                            <!--begin::Item 3-->
                            <div class="d-flex flex-column flex-center h-200px w-200px h-lg-250px w-lg-250px m-3 bgi-no-repeat bgi-position-center bgi-size-contain"
                                style="background-image: url('{{ asset('assets/media/svg/misc/octagon.svg') }}')">
                                <span class="svg-icon svg-icon-2tx svg-icon-warning mb-3">
                                    <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24"
                                        viewBox="0 0 24 24" fill="none">
                                        <path opacity="0.3"
                                            d="M20 3H4C2.89543 3 2 3.89543 2 5V16C2 17.1046 2.89543 18 4 18H4.5C5.05228 18 5.5 18.4477 5.5 19V21.5052C5.5 22.1441 6.21212 22.5253 6.74376 22.1708L11.4885 19.0077C12.4741 18.3506 13.6321 18 14.8167 18H20C21.1046 18 22 17.1046 22 16V5C22 3.89543 21.1046 3 20 3Z"
                                            fill="currentColor" />
                                        <rect x="6" y="12" width="7" height="2" rx="1"
                                            fill="currentColor" />
                                        <rect x="6" y="7" width="12" height="2" rx="1"
                                            fill="currentColor" />
                                    </svg>
                                </span>
                                <div class="text-center px-4">
                                    <div class="fs-2 fw-bolder text-white mb-1">Device Lock</div>
                                    <span class="text-gray-500 fw-bold fs-6">1 Perangkat / Sesi</span>
                                </div>
                            </div>
                            <!--end::Item 3-->
                        </div>
                    </div>
                    <!--end::Statistics-->
                </div>
                <!--end::Container-->
            </div>
            <!--end::Wrapper-->
        </div>
        <!--end::Security & Features Section-->

        <!--begin::Footer Section-->
        <div class="mb-0">
            <!--begin::Wrapper-->
            <div class="landing-dark-bg">
                <!--begin::Separator-->
                <div class="landing-dark-separator"></div>
                <!--end::Separator-->
                <!--begin::Container-->
                <div class="container">
                    <!--begin::Wrapper-->
                    <div class="d-flex flex-column flex-md-row flex-stack py-7 py-lg-10">
                        <!--begin::Copyright-->
                        <div class="d-flex align-items-center order-2 order-md-1">
                            <a href="{{ url('/') }}" class="d-flex align-items-center text-decoration-none">
                                <div class="symbol symbol-30px me-3">
                                    <span class="symbol-label bg-primary">
                                        <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16"
                                            viewBox="0 0 24 24" fill="none">
                                            <path
                                                d="M3 3H10V10H3V3ZM5 5V8H8V5H5ZM14 3H21V10H14V3ZM16 5V8H19V5H16ZM3 14H10V21H3V14ZM5 16V19H8V16H5ZM14 14H16V16H14V14ZM18 14H21V16H18V14ZM16 16H18V18H16V16ZM14 18H16V21H14V18ZM18 18H21V21H18V18Z"
                                                fill="white" />
                                        </svg>
                                    </span>
                                </div>
                                <span class="fs-5 fw-bolder text-white">PRESENSI<span
                                        class="text-primary">QR</span></span>
                            </a>
                            <span class="mx-5 fs-6 fw-bold text-gray-600 pt-1">© {{ date('Y') }} ITS Mandala -
                                Sistem Presensi Perkuliahan.</span>
                        </div>
                        <!--end::Copyright-->
                        <!--begin::Menu-->
                        <ul class="menu menu-gray-600 menu-hover-primary fw-bold fs-6 fs-md-5 order-1 mb-5 mb-md-0">
                            <li class="menu-item">
                                <a href="#cara-kerja" class="menu-link px-2" data-kt-scroll-toggle="true">Panduan</a>
                            </li>
                            <li class="menu-item mx-5">
                                <a href="{{ url('/dashboard') }}" class="menu-link px-2">Portal Login</a>
                            </li>
                        </ul>
                        <!--end::Menu-->
                    </div>
                    <!--end::Wrapper-->
                </div>
                <!--end::Container-->
            </div>
            <!--end::Wrapper-->
        </div>
        <!--end::Footer Section-->

        <!--begin::Scrolltop-->
        <div id="kt_scrolltop" class="scrolltop" data-kt-scrolltop="true">
            <span class="svg-icon">
                <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24"
                    fill="none">
                    <rect opacity="0.5" x="13" y="6" width="13" height="2" rx="1"
                        transform="rotate(90 13 6)" fill="black" />
                    <path
                        d="M12.5657 8.56569L16.75 12.75C17.1642 13.1642 17.8358 13.1642 18.25 12.75C18.6642 12.3358 18.6642 11.6642 18.25 11.25L12.7071 5.70711C12.3166 5.31658 11.6834 5.31658 11.2929 5.70711L5.75 11.25C5.33579 11.6642 5.33579 12.3358 5.75 12.75C6.16421 13.1642 6.83579 13.1642 7.25 12.75L11.4343 8.56569C11.7467 8.25327 12.2533 8.25327 12.5657 8.56569Z"
                        fill="black" />
                </svg>
            </span>
        </div>
        <!--end::Scrolltop-->
    </div>
    <!--end::Main-->
    <script>
        var hostUrl = "{{ asset('assets') }}/";
    </script>
    <!--begin::Javascript-->
    <script src="{{ asset('assets/plugins/global/plugins.bundle.js') }}"></script>
    <script src="{{ asset('assets/js/scripts.bundle.js') }}"></script>
    <!--end::Javascript-->
</body>
<!--end::Body-->

</html>
