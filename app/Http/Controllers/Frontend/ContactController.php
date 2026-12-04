<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use App\Models\Contact;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\StreamedResponse;
use Illuminate\View\View;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Log;
use Throwable;

class ContactController extends Controller
{
    public function export(Request $request): StreamedResponse
    {
        $request->user()->can('contact.list') || abort(403);

        $validated = $request->validate([
            'contact_ids' => ['sometimes', 'array'],
            'contact_ids.*' => ['integer', 'distinct', 'exists:contacts,id'],
        ]);

        $query = Contact::query()->select(['id', 'name', 'email', 'phone', 'course'])->orderBy('id');

        if (!empty($validated['contact_ids'])) {
            $query->whereIn('id', $validated['contact_ids']);
        }

        return response()->streamDownload(function () use ($query) {
            $output = fopen('php://output', 'w');
            fwrite($output, "\xEF\xBB\xBF");
            fputcsv($output, ['ID', 'Name', 'Email', 'Phone', 'Course']);

            $query->chunk(500, function ($contacts) use ($output) {
                foreach ($contacts as $contact) {
                    fputcsv($output, [$contact->id, $contact->name, $contact->email, $contact->phone, $contact->course]);
                }
            });

            fclose($output);
        }, 'contacts-' . now()->format('Y-m-d-His') . '.csv', [
            'Content-Type' => 'text/csv; charset=UTF-8',
        ]);
    }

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
        'name'   => ['required', 'string', 'max:255'],
        'phone'  => ['required', 'string', 'max:30'],
        'email'  => ['required', 'email', 'max:255'],
        'course' => ['required', 'string', 'max:255'],
    ]);

    // Save contact in database
    $contact = Contact::create($validated);

    /*
    |--------------------------------------------------------------------------
    | Send Email Notification
    |--------------------------------------------------------------------------
    */

    try {
        Mail::raw(
            "A new enrollment inquiry has been submitted.\n\n" .
            "Contact ID: {$contact->id}\n" .
            "Name: {$contact->name}\n" .
            "Phone: {$contact->phone}\n" .
            "Email: {$contact->email}\n" .
            "Course: {$contact->course}\n",
            function ($message) {
                $message
                    ->to('sadman@liacollege.edu.au')
                    ->subject('New Enrollment Inquiry - Christmas Offer – Community Services Qualifications via RPL – $999');
            }
        );
    } catch (Throwable $e) {
        Log::error('Enrollment Email Error', [
            'contact_id' => $contact->id,
            'error' => $e->getMessage(),
        ]);
    }

    return back()->with(
        'success',
        'Thank you! Your inquiry has been submitted successfully.'
    );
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
