<?php

namespace App\Http\Controllers\Site;

use App\Http\Controllers\Controller;
use App\Http\Requests\Site\ContactRequest;
use App\Models\ContactMessage;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class ContactController extends Controller
{
    public function show(): View
    {
        return view('site.contact');
    }

    public function store(ContactRequest $request): RedirectResponse
    {
        ContactMessage::create($request->safe()->except('website') + ['ip_address' => $request->ip()]);

        return redirect()->route('contact')->with('success', 'Terima kasih, pesan Anda sudah kami terima dan akan segera kami tanggapi.');
    }
}
