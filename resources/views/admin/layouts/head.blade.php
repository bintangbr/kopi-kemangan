<meta charset="utf-8" />
<title>@yield('title', 'Admin') | Kopi Kemangan</title>
<meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
<meta http-equiv="X-UA-Compatible" content="IE=edge" />
<meta name="csrf-token" content="{{ csrf_token() }}">

<!-- App favicon -->
<link rel="shortcut icon" href="{{ asset('admin/images/favicon.ico') }}">

<!-- Plugin css -->
<link href="{{ asset('admin/plugins/sweet-alert2/sweetalert2.min.css') }}" rel="stylesheet" type="text/css">
<link href="{{ asset('admin/plugins/animate/animate.min.css') }}" rel="stylesheet" type="text/css">

@stack('styles')

<!-- App css -->
<link href="{{ asset('admin/css/bootstrap.min.css') }}" rel="stylesheet" type="text/css" />
<link href="{{ asset('admin/css/icons.min.css') }}" rel="stylesheet" type="text/css" />
<link href="{{ asset('admin/css/app.min.css') }}" rel="stylesheet" type="text/css" />
