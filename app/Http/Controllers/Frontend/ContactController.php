<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use App\Models\Contact;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ContactController extends Controller
{
    public function index(Request $request): View
    {
        $request->user()->can('contact.list') || abort(403);

        $contacts = Contact::query()
            ->select([
                'id',
                'name',
                'email',
                'phone',
                'course',
            ])
            ->latest()
            ->get();

        return view(
            'backend.pages.contacts.index',
            compact('contacts')
        );
    }


public function store(Request $request)
{
    $validated = $request->validate([
        'name'    => ['required', 'string', 'max:255'],
        'phone'   => ['required', 'string', 'max:30'],
        'email'   => ['required', 'email', 'max:255'],
        'course'  => ['required', 'string', 'max:255'],
    ]);

   
    Contact::create($validated);

    return back()->with('success', 'Thank you! Your inquiry has been submitted successfully.');
}

   public function destroy(Request $request, string $role,Contact $contact): RedirectResponse
    {
        $request->user()->can('contact.delete') || abort(403);
        $contact->delete();

        return back()->with(
            'success',
            'Contact deleted successfully.'
        );
    }
}
