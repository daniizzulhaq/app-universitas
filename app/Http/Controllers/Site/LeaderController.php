<?php

namespace App\Http\Controllers\Site;

use App\Http\Controllers\Controller;
use App\Models\Leader;
use Illuminate\View\View;

class LeaderController extends Controller
{
    public function __invoke(): View
    {
        return view('site.leaders', ['leaders' => Leader::query()->orderBy('sort_order')->get()]);
    }
}
