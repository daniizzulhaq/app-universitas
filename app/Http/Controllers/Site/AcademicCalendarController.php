<?php

namespace App\Http\Controllers\Site;

use App\Http\Controllers\Controller;
use App\Models\AcademicCalendar;
use Illuminate\Http\Request;
use Illuminate\View\View;

class AcademicCalendarController extends Controller
{
    public function __invoke(Request $request): View
    {
        $years = AcademicCalendar::query()->distinct()->orderByDesc('academic_year')->pluck('academic_year');
        $year = $years->contains($request->query('tahun')) ? $request->query('tahun') : $years->first();

        $events = AcademicCalendar::query()
            ->where('academic_year', $year)
            ->orderBy('start_date')
            ->get()
            ->groupBy(fn (AcademicCalendar $e) => $e->semester ?: 'Umum');

        return view('site.calendar', compact('years', 'year', 'events'));
    }
}
