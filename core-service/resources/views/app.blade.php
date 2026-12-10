<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">

        <title inertia>{{ config('app.name', 'PepeBot - Asisten Virtual Desa Pepe') }}</title>
        <link rel="icon" type="image/png" href="{{ asset('images/pepebot-mascot.png') }}">

        <!-- Open Graph / WhatsApp Link Preview -->
        <meta name="description" content="Asisten virtual layanan informasi administrasi dan dokumen Desa Pepe, Sidoarjo.">
        <meta property="og:type" content="website">
        <meta property="og:site_name" content="PepeBot Desa Pepe">
        <meta property="og:title" content="PepeBot - Asisten Virtual Desa Pepe">
        <meta property="og:description" content="Tanya syarat pengurusan KTP, KK, akte, surat keterangan, dan layanan administrasi Desa Pepe secara cepat.">
        <meta property="og:url" content="{{ url()->current() }}">
        <meta property="og:image" content="{{ asset('images/pepebot-mascot.png') }}">

        <!-- Fonts -->
        <link rel="preconnect" href="https://fonts.bunny.net">
        <link href="https://fonts.bunny.net/css?family=figtree:400,500,600&display=swap" rel="stylesheet" />

        <!-- Scripts -->
        @routes
        @viteReactRefresh
        @vite(['resources/js/app.jsx', "resources/js/Pages/{$page['component']}.jsx"])
        @inertiaHead
    </head>
    <body class="font-sans antialiased">
        @inertia
    </body>
</html>
