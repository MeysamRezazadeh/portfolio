@php
    $s        = $globalSettings ?? [];
    $name     = $s['owner_name']  ?? config('portfolio.owner.name');
    $title    = $s['seo_title']   ?? $name.', '.($s['owner_title'] ?? config('portfolio.owner.title'));
    $desc     = $s['seo_description'] ?? config('portfolio.seo.description');
    $ogImage  = asset(config('portfolio.seo.og_image'));
@endphp
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <meta name="csrf-token" content="{{ csrf_token() }}" />
    <meta name="color-scheme" content="dark" />
    <meta name="theme-color" content="#0b0b0a" />

    <title>@yield('title', $title)</title>
    <meta name="description" content="@yield('description', $desc)" />
    <meta name="keywords"    content="{{ $s['seo_keywords'] ?? '' }}" />
    <meta name="author"      content="{{ $name }}" />
    <link rel="canonical"    href="{{ url('/') }}" />

    <meta property="og:type"         content="website" />
    <meta property="og:url"          content="{{ url('/') }}" />
    <meta property="og:title"        content="@yield('title', $title)" />
    <meta property="og:description"  content="@yield('description', $desc)" />
    <meta property="og:image"        content="{{ $ogImage }}" />
    <meta name="twitter:card"        content="summary_large_image" />

    <link rel="icon" href="{{ asset('favicon.ico') }}" sizes="48x48" />
    <link rel="icon" type="image/svg+xml" href="{{ asset('favicon.svg') }}" />
    <link rel="apple-touch-icon" href="{{ asset('apple-touch-icon.png') }}" />
    <link rel="manifest" href="{{ asset('site.webmanifest') }}" />

    <link rel="preconnect" href="https://fonts.googleapis.com" />
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin />
    <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Archivo:wdth,wght@62..125,500..800&family=IBM+Plex+Mono:wght@400;500;600&family=IBM+Plex+Sans:ital,wght@0,400;0,500;0,600;1,400&display=swap" />

    @vite(['resources/css/app.css', 'resources/js/app.js'])
    @livewireStyles
    @stack('head')
</head>
<body>
    <a href="#work" class="skip-link">Skip to work</a>

    @yield('content')

    @livewireScripts
    @stack('scripts')
</body>
</html>
