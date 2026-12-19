@props(['active' => true, 'on' => 'Terbit', 'off' => 'Draf'])

<span @class(['chip', 'bg-emerald-50 text-emerald-700' => $active, 'bg-slate-100 text-slate-500' => ! $active])>
    <span @class(['size-1.5 rounded-full', 'bg-emerald-500' => $active, 'bg-slate-400' => ! $active])></span>
    {{ $active ? $on : $off }}
</span>
