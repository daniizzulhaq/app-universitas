<?php

namespace App\Http\Controllers\Site;

use App\Http\Controllers\Controller;
use App\Models\Agenda;
use Illuminate\Http\Request;
use Illuminate\View\View;

class AgendaController extends Controller
{
    public function index(Request $request): View
    {
        $past = $request->query('tampil') === 'lalu';

        $agendas = Agenda::query()
            ->published()
            ->when($past,
                fn ($q) => $q->where('start_at', '<', today())->where(fn ($q) => $q->whereNull('end_at')->orWhere('end_at', '<', now()))->orderByDesc('start_at'),
                fn ($q) => $q->upcoming())
            ->paginate(10)->withQueryString();

        return view('site.agendas.index', compact('agendas', 'past'));
    }

    public function show(Agenda $agenda): View
    {
        abort_unless($agenda->is_published, 404);

        return view('site.agendas.show', [
            'agenda' => $agenda,
            'upcoming' => Agenda::query()->upcoming()->whereKeyNot($agenda->id)->take(4)->get(),
        ]);
    }
}
