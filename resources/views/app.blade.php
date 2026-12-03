<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    {{-- Global fonts --}}
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=instrument-sans:400,500,600" rel="stylesheet">

    {{-- Favicons --}}
    <link rel="icon" type="image/x-icon" href="{{ asset('storage/upload/agency/rits_icon.ico') }}">
    <link rel="icon" type="image/png" sizes="32x32" href="{{ asset('storage/upload/agency/logo.png') }}">
    <link rel="apple-touch-icon" sizes="180x180" href="{{ asset('storage/upload/agency/logo.png') }}">

    {{-- Tracking scripts: Public pages only --}}
    @if (!request()->is('admin*'))
        @include('partials.google-tag-manager-head')
        @include('partials.adsense')
        @include('partials.google-ads')
    @endif

    @routes
    @vite(['resources/js/app.ts'])

    {{-- Dynamic page metadata from Inertia --}}
    @inertiaHead
</head>

<body class="font-sans antialiased">

    @if (!request()->is('admin*'))
        @include('partials.google-tag-manager-body')
    @endif

    @inertia

</body>

</html>
