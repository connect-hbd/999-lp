<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use App\Models\EligibilityApplication;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\Rule;
use Throwable;
use Illuminate\View\View;

use Illuminate\Http\RedirectResponse;
use Symfony\Component\HttpFoundation\StreamedResponse;


class CheckEligibilityController extends Controller
{
     public function export(Request $request): StreamedResponse
    {
        $request->user()->can('eligibility.list') || abort(403);

        $validated = $request->validate([
            'application_ids' => ['sometimes', 'array'],
            'application_ids.*' => ['integer', 'distinct', 'exists:eligibility_applications,id'],
        ]);

        $query = EligibilityApplication::query()->select(['id', 'first_name', 'last_name', 'email', 'phone', 'industry', 'qualification', 'experience_years', 'experience_location', 'has_formal_qualification', 'state'])->orderBy('id');

        if (!empty($validated['application_ids'])) {
            $query->whereIn('id', $validated['application_ids']);
        }

        return response()->streamDownload(function () use ($query) {
            $output = fopen('php://output', 'w');
            fwrite($output, "\xEF\xBB\xBF");
            fputcsv($output, ['ID', 'First Name', 'Last Name', 'Email', 'Phone', 'Industry', 'Qualification', 'Experience Years', 'Experience Location', 'Has Formal Qualification', 'State']);

            $query->chunk(500, function ($applications) use ($output) {
                foreach ($applications as $application) {
                    fputcsv($output, [$application->id, $application->first_name, $application->last_name, $application->email, $application->phone, $application->industry, $application->qualification, $application->experience_years, $application->experience_location, $application->has_formal_qualification, $application->state]);
                }
            });

            fclose($output);
        }, 'eligibility-applications-' . now()->format('Y-m-d-His') . '.csv', [
            'Content-Type' => 'text/csv; charset=UTF-8',
        ]);
    }
   public function index(Request $request): View
    {
         $request->user()->can('eligibility.list') || abort(403);
         
         $eligibilityApplications = EligibilityApplication::query()
            ->select([
                'id',
                'first_name',
                'last_name',
                'email',
                'phone',
                'industry',
                'qualification',
                'experience_years',
                'experience_location',
                'has_formal_qualification',
                'state',
            ])
            ->orderByDesc('id')
            ->paginate(25)
            ->withQueryString();

        return view('backend.pages.check-eligibility.index', compact('eligibilityApplications'));
    }

    public function submit(Request $request): JsonResponse
    {
        $industries = json_decode(File::get(resource_path('data/industries.json')), true) ?? [];
        $courses = json_decode(File::get(resource_path('data/qualifications.json')), true) ?? [];
        $industrySlugs = collect($industries)->pluck('slug')->all();
        $qualificationNames = collect($courses)->pluck('name')->all();

        $validator = Validator::make($request->all(), [
            'first_name' => ['required', 'string', 'max:255'],
            'last_name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255'],
            'phone' => ['required', 'string', 'max:30'],

            'industry' => ['required', 'string', Rule::in($industrySlugs)],
            'qualification' => ['required', 'string', Rule::in($qualificationNames)],
            'experience_years' => [
                'required',
                'integer',
                'min:0',
                'max:50',
            ],
            'experience_location' => ['required', 'string', Rule::in(['Australia', 'Overseas', 'Both'])],

            'has_formal_qualification' => [
                'required',
                'boolean',
            ],
            'state' => ['required', 'string', 'in:'.implode(',', array_keys(EligibilityApplication::STATES))],
            'terms_accepted' => ['required', 'accepted'],
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'message' => 'Please correct the highlighted errors.',
                'errors' => $validator->errors(),
            ], 422);
        }

        $data = $validator->validated();
        $industry = collect($industries)->firstWhere('slug', $data['industry']);
        $course = collect($courses)->first(fn ($course) =>
            $course['name'] === $data['qualification'] && $course['category_slug'] === $data['industry']
        );
        if (! $course) {
            return response()->json([
                'success' => false,
                'message' => 'The selected qualification does not belong to that industry.',
                'errors' => ['qualification' => ['Please select a qualification for the chosen industry.']],
            ], 422);
        }
        $industryName = $industry['name'] ?? $data['industry'];
        $qualificationName = $course['name'];

        /*
        |--------------------------------------------------------------------------
        | Save Application
        |--------------------------------------------------------------------------
        */

        $application = EligibilityApplication::create([
            'first_name' => $data['first_name'],
            'last_name' => $data['last_name'],
            'email' => $data['email'],
            'phone' => $data['phone'],

            'industry' => $data['industry'],
            'qualification' => $qualificationName,
            'experience_years' => $data['experience_years'],
            'experience_location' => $data['experience_location'],
            'has_formal_qualification' => $data['has_formal_qualification'],
            'state' => $data['state'],
            'terms_accepted' => $data['terms_accepted'],
        ]);

        /*
        |--------------------------------------------------------------------------
        | Send Email
        |--------------------------------------------------------------------------
        */

        try {
            Mail::raw(
                "Application ID: {$application->id}\n".
                "Name: {$application->first_name} {$application->last_name}\n".
                "Phone: {$application->phone}\n".
                "Email: {$application->email}\n".
                "Industry: {$industryName}\n".
                "Qualification: {$qualificationName}\n".
                "Experience: {$application->experience_years} years\n".
                "Experience Location: {$application->experience_location}\n".
                "State: {$application->state}\n".
                'Formal Qualification: '.
                ($application->has_formal_qualification ? 'Yes' : 'No'),
                function ($message) {
                    $message
                        ->to('mannan.hbdservices@gmail.com')
                        ->subject(
                            'New Eligibility Application - 999 lia College'
                        );
                }
            );
        } catch (Throwable $e) {
            Log::error('Eligibility Email Error', [
                'application_id' => $application->id,
                'error' => $e->getMessage(),
            ]);
        }

        return response()->json([
            'success' => true,
            'message' => 'Thank you! Your eligibility check has been submitted successfully.',
        ]);
    }
}
