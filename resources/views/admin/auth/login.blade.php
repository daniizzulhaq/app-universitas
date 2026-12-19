<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="robots" content="noindex, nofollow">
    <title>Masuk — Admin {{ $site->get('site_name') }}</title>
    @if ($site->asset('favicon'))
        <link rel="icon" href="{{ $site->asset('favicon') }}">
    @endif
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <style>{!! $site->brandCss() !!}</style>
</head>
<body class="login-shell grid min-h-screen lg:grid-cols-2">
    <div style="--campus-login-image: url('{{ $site->asset('hero_image') ?: asset('images/campus.webp') }}')" class="login-visual relative hidden overflow-hidden bg-primary-950 p-12 text-white lg:flex lg:flex-col lg:justify-between">
        <div class="bg-dots absolute inset-0 opacity-40"></div>
        <div class="absolute -bottom-40 -left-20 size-[30rem] rounded-full bg-accent/20 blur-3xl"></div>
        <x-site-logo light class="relative" />
        <div class="relative">
            <p class="font-display text-4xl leading-tight font-semibold">Kelola informasi kampus<br>dengan mudah.</p>
            <p class="mt-4 max-w-md text-white/60">Berita, pengumuman, program studi, hingga identitas kampus — semua diatur dari satu tempat.</p>
        </div>
        <p class="relative text-xs text-white/40">&copy; {{ now()->year }} {{ $site->get('site_name') }}</p>
    </div>

    <div class="flex items-center justify-center p-6 sm:p-12">
        <div class="login-form-card w-full max-w-md">
            <x-site-logo class="mb-10 lg:hidden" />
            <h1 class="text-2xl font-bold text-slate-900">Selamat datang kembali.</h1>
            <p class="mt-1 text-sm text-slate-500">Masuk untuk mengelola informasi dan layanan kampus.</p>

            @if (session('status'))
                <p class="mt-6 rounded-lg bg-emerald-50 px-4 py-3 text-sm text-emerald-700">{{ session('status') }}</p>
            @endif

            <form method="POST" action="{{ route('admin.login.store') }}" class="mt-8 space-y-5">
                @csrf
                <div>
                    <label for="email" class="form-label">Email</label>
                    <input id="email" type="email" name="email" value="{{ old('email') }}" required autofocus autocomplete="username" @class(['form-control py-2.5', '!border-red-400' => $errors->has('email')])>
                    @error('email')<p class="mt-1 text-sm text-red-600">{{ $message }}</p>@enderror
                </div>
                <div x-data="{ show: false }">
                    <label for="password" class="form-label">Kata sandi</label>
                    <div class="relative">
                        <input id="password" :type="show ? 'text' : 'password'" type="password" name="password" required autocomplete="current-password" class="form-control py-2.5 pr-11">
                        <button type="button" @click="show = ! show" class="absolute inset-y-0 right-0 grid w-11 place-items-center text-slate-400 hover:text-slate-700" :aria-label="show ? 'Sembunyikan kata sandi' : 'Tampilkan kata sandi'">
                            <span x-show="! show">@svg('heroicon-o-eye', 'size-5')</span>
                            <span x-show="show" x-cloak>@svg('heroicon-o-eye-slash', 'size-5')</span>
                        </button>
                    </div>
                    @error('password')<p class="mt-1 text-sm text-red-600">{{ $message }}</p>@enderror
                </div>
                <label class="flex items-center gap-2 text-sm text-slate-600">
                    <input type="checkbox" name="remember" value="1" class="rounded border-slate-300 text-primary focus:ring-primary"> Ingat saya
                </label>
                <button class="btn btn-primary btn-lg w-full rounded-lg">Masuk</button>
            </form>
            <a href="{{ route('home') }}" class="mt-8 inline-flex items-center gap-1 text-sm text-slate-500 hover:text-primary">@svg('heroicon-m-arrow-left', 'size-4') Kembali ke situs</a>
        </div>
    </div>
</body>
</html>
