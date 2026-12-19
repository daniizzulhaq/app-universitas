@extends('layouts.admin')

@section('title', 'Pengguna')

@section('content')
    <x-admin.page-header title="Pengguna Admin" subtitle="Administrator mengelola semuanya; Editor hanya mengelola konten.">
        <x-slot:actions>
            <a href="{{ route('admin.users.create') }}" class="btn btn-primary rounded-lg">@svg('heroicon-o-user-plus', 'size-4') Tambah pengguna</a>
        </x-slot:actions>
    </x-admin.page-header>

    <div class="admin-card overflow-x-auto">
        <table class="table-admin">
            <thead><tr><th>Nama</th><th>Peran</th><th>Status</th><th>Login terakhir</th><th class="sr-only">Aksi</th></tr></thead>
            <tbody>
                @foreach ($users as $user)
                    <tr>
                        <td>
                            <p class="font-semibold text-slate-900">{{ $user->name }} @if ($user->is(auth()->user()))<span class="chip bg-slate-100 text-slate-500">Anda</span>@endif</p>
                            <p class="text-xs text-slate-500">{{ $user->email }}</p>
                        </td>
                        <td>{{ \App\Models\User::ROLES[$user->role] ?? $user->role }}</td>
                        <td><x-admin.status :active="$user->is_active" on="Aktif" off="Nonaktif" /></td>
                        <td class="whitespace-nowrap text-slate-500">{{ $user->last_login_at?->diffForHumans() ?? 'Belum pernah' }}</td>
                        <td><x-admin.row-actions :edit="route('admin.users.edit', $user)" :delete="auth()->user()->can('delete', $user) ? route('admin.users.destroy', $user) : null" /></td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
    {{ $users->links() }}
@endsection
