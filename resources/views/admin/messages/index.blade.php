@extends('layouts.admin')

@section('title', 'Pesan Masuk')

@section('content')
    <x-admin.page-header title="Pesan Masuk" subtitle="Pesan dari formulir halaman Kontak." />

    <div class="admin-card">
        <div class="flex flex-col gap-3 border-b border-slate-100 p-4 sm:flex-row sm:items-center sm:justify-between">
            <div class="inline-flex rounded-lg bg-slate-100 p-1 text-sm">
                <a href="{{ route('admin.messages.index') }}" @class(['rounded-md px-3 py-1.5 font-semibold', 'bg-white shadow-sm' => request('filter') !== 'unread', 'text-slate-500' => request('filter') === 'unread'])>Semua</a>
                <a href="{{ route('admin.messages.index', ['filter' => 'unread']) }}" @class(['rounded-md px-3 py-1.5 font-semibold', 'bg-white shadow-sm' => request('filter') === 'unread', 'text-slate-500' => request('filter') !== 'unread'])>Belum dibaca</a>
            </div>
            <x-admin.search placeholder="Cari nama, email, perihal…" />
        </div>
        <ul class="divide-y divide-slate-100">
            @forelse ($messages as $message)
                <li>
                    <a href="{{ route('admin.messages.show', $message) }}" @class(['flex items-start gap-4 px-5 py-4 hover:bg-slate-50', 'bg-accent-50/40' => ! $message->read_at])>
                        <span @class(['mt-2 size-2 shrink-0 rounded-full', 'bg-accent' => ! $message->read_at, 'bg-slate-200' => $message->read_at])></span>
                        <span class="min-w-0 flex-1">
                            <span class="flex items-center justify-between gap-3">
                                <span @class(['truncate text-sm', 'font-bold text-slate-900' => ! $message->read_at, 'font-medium text-slate-700' => $message->read_at])>{{ $message->name }} <span class="font-normal text-slate-400">&lt;{{ $message->email }}&gt;</span></span>
                                <span class="shrink-0 text-xs text-slate-400">{{ $message->created_at->diffForHumans() }}</span>
                            </span>
                            <span class="block truncate text-sm font-semibold text-slate-800">{{ $message->subject }}</span>
                            <span class="block truncate text-sm text-slate-500">{{ $message->message }}</span>
                        </span>
                    </a>
                </li>
            @empty
                <li class="py-12 text-center text-sm text-slate-500">Tidak ada pesan.</li>
            @endforelse
        </ul>
    </div>
    {{ $messages->links() }}
@endsection
