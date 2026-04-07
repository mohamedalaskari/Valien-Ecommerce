<!DOCTYPE html>
<html lang="ar" dir="rtl" data-theme="light">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title')</title>
    @include('admin.layouts.links')
    @vite(['resources/css/admin/dashboard/index.css' , 'resources/css/admin/datatable/index.css' ])
</head>
<body class="theme-blue font-medium">

    @include('admin.layouts.sidebar')

    @include('admin.layouts.navbar')

    @yield('content')

    @include('admin.layouts.setting')
    @include('admin.layouts.script')
    @yield('datatable-script')
</body>
</html>
