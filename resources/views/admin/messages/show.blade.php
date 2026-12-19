@extends('layouts.admin')

@section('title', $message->subject)

@section('content')
    <x-admin.page-header :title="$message->subject" :back="route('admin.messages.index')">
        <x-slot:actions>
            <a href="mailto:{{ $message->email }}?subject={{ rawurlencode('Re: '.$message->subject) }}" class="btn btn-primary rounded-lg">@svg('heroicon-o-arrow-uturn-left', 'size-4') Balas via email</a>
            @if ($wa = \App\Services\SettingService::whatsappLink($message->phone))
                <a href="{{ $wa }}" target="_blank" rel="noopener" class="btn btn-outline rounded-lg">@svg('si-whatsapp', 'size-4') WhatsApp</a>
            @endif
            @can('delete', $message)
                <form method="POST" action="{{ route('admin.messages.destroy', $message) }}" onsubmit="return confirm('Hapus pesan ini?')">
                    @csrf
                    @method('DELETE')
                    <button class="btn rounded-lg border border-red-200 bg-white text-red-600 hover:bg-red-50">@svg('heroicon-o-trash', 'size-4') Hapus</button>
                </form>
            @endcan
        </x-slot:actions>
    </x-admin.page-header>

    <div class="admin-card max-w-3xl">
        <dl class="grid gap-4 border-b border-slate-100 p-6 text-sm sm:grid-cols-3">
            <div><dt class="text-xs text-slate-400">Pengirim</dt><dd class="font-semibold text-slate-900">{{ $message->name }}</dd></div>
            <div><dt class="text-xs text-slate-400">Email</dt><dd class="break-all"><a href="mailto:{{ $message->email }}" class="text-primary">{{ $message->email }}</a></dd></div>
            <div><dt class="text-xs text-slate-400">Telepon</dt><dd>{{ $message->phone ?: '—' }}</dd></div>
            <div><dt class="text-xs text-slate-400">Diterima</dt><dd>{{ $message->created_at->translatedFormat('d F Y, H.i') }}</dd></div>
        </dl>
        <div class="p-6 text-sm leading-relaxed whitespace-pre-line text-slate-700">{{ $message->message }}</div>
    </div>
@endsection
