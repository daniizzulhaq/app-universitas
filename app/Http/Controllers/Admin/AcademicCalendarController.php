<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\AcademicCalendarRequest;
use App\Models\AcademicCalendar;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class AcademicCalendarController extends Controller
{
    public function index(Request $request): View
    {
        $this->authorize('viewAny', AcademicCalendar::class);

        $years = AcademicCalendar::query()->distinct()->orderByDesc('academic_year')->pluck('academic_year');
        $year = $request->query('year', $years->first());

        $calendars = AcademicCalendar::query()
            ->when($year, fn ($q) => $q->where('academic_year', $year))
            ->orderBy('start_date')
            ->get();

        return view('admin.calendars.index', compact('calendars', 'years', 'year'));
    }

    public function create(): View
    {
        $this->authorize('create', AcademicCalendar::class);

        return view('admin.calendars.form', [
            'calendar' => new AcademicCalendar([
                'academic_year' => AcademicCalendar::query()->max('academic_year'),
                'semester' => 'Ganjil',
            ]),
        ]);
    }

    public function store(AcademicCalendarRequest $request): RedirectResponse
    {
        $calendar = AcademicCalendar::create($request->validated());

        return redirect()->route('admin.calendars.index', ['year' => $calendar->academic_year])->with('success', 'Kegiatan kalender ditambahkan.');
    }

    public function edit(AcademicCalendar $calendar): View
    {
        $this->authorize('update', $calendar);

        return view('admin.calendars.form', compact('calendar'));
    }

    public function update(AcademicCalendarRequest $request, AcademicCalendar $calendar): RedirectResponse
    {
        $calendar->update($request->validated());

        return redirect()->route('admin.calendars.index', ['year' => $calendar->academic_year])->with('success', 'Kegiatan kalender diperbarui.');
    }

    public function destroy(AcademicCalendar $calendar): RedirectResponse
    {
        $this->authorize('delete', $calendar);

        $calendar->delete();

        return back()->with('success', 'Kegiatan kalender dihapus.');
    }
}
