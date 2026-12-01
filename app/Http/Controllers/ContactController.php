<?php

namespace App\Http\Controllers;

use App\Http\Requests\ContactRequest;
use App\Mail\ContactInquiryMail;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Mail;

class ContactController extends Controller
{
    public function store(ContactRequest $request, string $locale): RedirectResponse
    {
        // Silently ignore bot submissions that populate the hidden honeypot field
        if ($request->filled('website')) {
            return back()->with('success', __('portfolio.contact.form.success_message'));
        }

        $validated = $request->safe()->except(['website']);
        $recipient = config('portfolio.contact.email');

        Mail::to($recipient)->send(new ContactInquiryMail($validated, $locale));

        return back()->with('success', __('portfolio.contact.form.success_message'));
    }
}
