<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    @php
        $siteName = $site->get('site_name');
        $pageTitle = trim($__env->yieldContent('title'));
        $fullTitle = $pageTitle ? $pageTitle.' — '.$siteName : ($site->get('meta_title') ?: $siteName.($site->get('site_tagline') ? ' | '.$site->get('site_tagline') : ''));
        $description = trim($__env->yieldContent('description')) ?: ($site->get('meta_description') ?: $site->get('site_description'));
        $ogImage = trim($__env->yieldContent('og_image')) ?: ($site->asset('hero_image') ?: $site->asset('logo'));
    @endphp
    <title>{{ $fullTitle }}</title>
    <meta name="description" content="{{ \Illuminate\Support\Str::limit(strip_tags($description), 170) }}">
    <link rel="canonical" href="{{ url()->current() }}">
    <meta property="og:type" content="website">
    <meta property="og:site_name" content="{{ $siteName }}">
    <meta property="og:title" content="{{ $fullTitle }}">
    <meta property="og:description" content="{{ \Illuminate\Support\Str::limit(strip_tags($description), 200) }}">
    <meta property="og:url" content="{{ url()->current() }}">
    @if ($ogImage)
        <meta property="og:image" content="{{ $ogImage }}">
    @endif
    <meta name="twitter:card" content="summary_large_image">
    <meta name="theme-color" content="{{ $site->get('color_primary') }}">
    @if ($site->asset('favicon'))
        <link rel="icon" href="{{ $site->asset('favicon') }}">
    @endif
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <style>{!! $site->brandCss() !!}</style>
    @stack('head')
</head>
<body class="site-shell flex min-h-screen flex-col">
    <a href="#konten" class="sr-only focus:not-sr-only focus:fixed focus:top-3 focus:left-3 focus:z-[100] focus:rounded-lg focus:bg-white focus:px-4 focus:py-2 focus:shadow-lg">Lewati ke konten</a>

    @include('partials.topbar')
    @include('partials.navbar')

    <main id="konten" class="flex-1">
        @yield('content')
    </main>

    @include('partials.footer')
    @include('partials.floating-whatsapp')
</body>
</html>
