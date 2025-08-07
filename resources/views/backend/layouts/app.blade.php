<!doctype html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>EIL {{$__env->yieldContent('title')== ''? '' : '| '}} @yield('title')</title>
    <link rel="icon" href="#" type="image/png" />
    <link href="{{ asset('backend') }}/plugins/vectormap/jquery-jvectormap-2.0.2.css" rel="stylesheet" />
    <link href="{{ asset('backend') }}/plugins/simplebar/css/simplebar.css" rel="stylesheet" />
    <link href="{{ asset('backend') }}/plugins/perfect-scrollbar/css/perfect-scrollbar.css" rel="stylesheet" />
    <link href="{{ asset('backend') }}/plugins/metismenu/css/metisMenu.min.css" rel="stylesheet" />
    <link href="{{ asset('backend') }}/plugins/datatable/css/dataTables.bootstrap5.min.css" rel="stylesheet" />
    <link href="{{ asset('backend') }}/plugins/iziToast/css/iziToast.css" rel="stylesheet" />
    <link href="{{ asset('backend') }}/plugins/input-tags/css/tagsinput.css" rel="stylesheet" />
    <link href="{{ asset('backend') }}/css/pace.min.css" rel="stylesheet" />
    <script src="{{ asset('backend') }}/js/pace.min.js"></script>
    <link href="{{ asset('backend') }}/css/bootstrap.min.css" rel="stylesheet">
    <link href="{{ asset('backend') }}/css/bootstrap-extended.css" rel="stylesheet">
    <link href="{{ asset('backend') }}/css/app.css" rel="stylesheet">
    <link href="{{ asset('backend') }}/css/icons.css" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('backend') }}/css/dark-theme.css" />
    <link rel="stylesheet" href="{{ asset('backend') }}/css/semi-dark.css" />
    <link rel="stylesheet" href="{{ asset('backend') }}/css/header-colors.css" />
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" />
    <link rel="stylesheet"
        href="https://cdn.jsdelivr.net/npm/select2-bootstrap-5-theme@1.3.0/dist/select2-bootstrap-5-theme.min.css" />
    @stack('styles')
</head>

<body>
    <div class="wrapper">
        @include('backend.layouts.includes.sidebar')
        @include('backend.layouts.includes.header')
        <div class="page-wrapper">
            <div class="page-content">
                @yield('content')
            </div>
        </div>
        @include('backend.layouts.includes.footer')
    </div>

    <script src="{{ asset('backend') }}/js/bootstrap.bundle.min.js"></script>
    <script src="{{ asset('backend') }}/js/jquery.min.js"></script>
    <script src="{{ asset('backend') }}/plugins/simplebar/js/simplebar.min.js"></script>
    <script src="{{ asset('backend') }}/plugins/metismenu/js/metisMenu.min.js"></script>
    <script src="{{ asset('backend') }}/plugins/perfect-scrollbar/js/perfect-scrollbar.js"></script>
    <script src="{{ asset('backend') }}/plugins/apexcharts-bundle/js/apexcharts.min.js"></script>
    <script src="{{ asset('backend') }}/plugins/datatable/js/jquery.dataTables.min.js"></script>
    <script src="{{ asset('backend') }}/plugins/datatable/js/dataTables.bootstrap5.min.js"></script>
    <script src="{{ asset('backend') }}/plugins/validation/jquery.validate.min.js"></script>
    <script src="{{ asset('backend') }}/plugins/iziToast/js/iziToast.js"></script>
    @include('vendor.lara-izitoast.toast')
    <script src="{{ asset('backend') }}/plugins/input-tags/js/tagsinput.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>
    <script src="{{ asset('backend') }}/js/app.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script src="{{ asset('backend') }}/js/submit.js"></script>
    @stack('scripts')
    <script src="{{ asset('backend') }}/js/custom.js"></script>
</body>

</html>
