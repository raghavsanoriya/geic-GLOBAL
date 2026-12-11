<?php

namespace App\Http\Controllers;

use App\Models\CmsPage;
use App\Models\CmsPageState;
use App\Rules\ValidEnquiryPhone;
use App\Support\DestinationCatalog;
use App\Support\DubaiCounsellingSlots;
use App\Support\DubaiPage;
use App\Support\RecordWebsiteEnquiry;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;

class CounsellingEnquiryController extends Controller
{
    public function __construct(private RecordWebsiteEnquiry $enquiries, private DubaiCounsellingSlots $dubaiSlots) {}

    /**
     * Store the standalone campaign landing-page profile request.
     */
    public function storeNewsletter(Request $request): JsonResponse
    {
        $data = $request->validate(['newsletter_email' => ['required', 'email:rfc', 'max:160']]);
        $path = parse_url((string) $request->headers->get('referer'), PHP_URL_PATH);
        $path = is_string($path) && str_starts_with($path, '/') ? mb_substr($path, 0, 160) : '/';
        $this->enquiries->store([
            'destination' => 'Newsletter',
            'full_name' => 'Email subscriber',
            'email' => $data['newsletter_email'],
            'phone' => 'Not provided',
            'city' => 'Not provided',
            'study_level' => 'Not provided',
            'preferred_intake' => 'Not provided',
            'preferred_course' => null,
            'english_test' => 'Not provided',
            'message' => 'Footer newsletter subscription.',
            'source_page' => $path,
            'source_form' => 'Website footer newsletter',
            ...$this->trackingAttributes($request),
            'created_at' => now(),
            'updated_at' => now(),
        ], $data);

        return response()->json(['success' => true, 'code' => 200, 'title' => 'Thank you', 'msg' => 'Your newsletter request has been saved.']);
    }

    public function storeLanding(Request $request): JsonResponse
    {
        return $this->storePromotional($request, '/landing');
    }

    public function storePromotion(Request $request, string $promotion): JsonResponse
    {
        $page = CmsPage::query()
            ->where('group', 'promotions')
            ->where('slug', $promotion)
            ->firstOrFail();
        $state = CmsPageState::query()->where('page_key', $page->page_key)->first();
        abort_unless($state?->status === 'published', 404);

        return $this->storePromotional($request, '/'.$page->path);
    }

    /**
     * Store a Global Uni Expo registration in the shared admin enquiries inbox.
     */
    public function storeExpo(Request $request): JsonResponse
    {
        return response()->json([
            'success' => false,
            'message' => 'Global Uni Expo registration is closed.',
        ], 410);
    }

    private function storePromotional(Request $request, string $sourcePage): JsonResponse
    {
        if ($request->filled('website')) {
            return response()->json([
                'success' => true,
                'message' => 'Thank you. Your enquiry has been received.',
            ]);
        }

        $data = $request->validate([
            'name' => ['required', 'string', 'max:120'],
            'phone' => ['required', 'string', 'max:24', new ValidEnquiryPhone],
            'email' => ['required', 'email:rfc', 'max:160'],
            'qualification' => ['required', 'string', 'max:100'],
            'passing_year' => ['required', 'integer', 'between:1990,2035'],
            'score' => ['required', 'string', 'max:30'],
            'country' => ['required', 'string', 'max:100'],
            'website' => ['nullable', 'max:0'],
        ]);

        $this->enquiries->store([
            'destination' => $data['country'],
            'full_name' => $data['name'],
            'email' => $data['email'],
            'phone' => $data['phone'],
            'city' => 'Not provided',
            'study_level' => $data['qualification'],
            'preferred_intake' => 'Passing year: '.$data['passing_year'],
            'preferred_course' => null,
            'english_test' => 'Not sure yet',
            'message' => 'Academic score: '.$data['score'],
            'source_page' => $sourcePage,
            ...$this->trackingAttributes($request),
            'created_at' => now(),
            'updated_at' => now(),
        ], $data);

        $this->recordConversion($request, $sourcePage, $data['country']);

        return response()->json([
            'success' => true,
            'message' => 'Thank you. Your profile evaluation request has been received.',
        ], 201);
    }

    /**
     * Store a study-abroad counselling enquiry from a destination page.
     */
    public function storeAustralia(Request $request): RedirectResponse
    {
        return $this->store($request, 'australia', 'Australia');
    }

    public function storeDestination(Request $request, string $destination): RedirectResponse
    {
        $details = DestinationCatalog::find($destination);

        abort_unless($details, 404);

        return $this->store($request, $details['slug'], $details['name']);
    }

    /**
     * Store a general enquiry from the dedicated contact page.
     */
    public function storeContact(Request $request): RedirectResponse
    {
        return $this->store($request, 'contact', 'General enquiry', '/contact#enquiry');
    }

    /**
     * Store the compact enquiry form displayed in detail-page heroes.
     */
    public function storeHero(Request $request): RedirectResponse
    {
        $validator = Validator::make($request->all(), [
            'full_name' => ['required', 'string', 'max:120'],
            'email' => ['required', 'email:rfc', 'max:160'],
            'phone' => ['required', 'string', 'max:24', new ValidEnquiryPhone],
            'source_context' => ['required', 'string', 'max:120'],
            'return_to' => ['required', 'regex:~^/(?:destinations|services|scholarships|tests)/[a-z\-]+\#overview$~'],
            'consent' => ['accepted'],
            'website' => ['nullable', 'max:0'],
        ], [
            'phone.regex' => 'Enter a valid phone number using digits and standard phone symbols.',
            'consent.accepted' => 'Please allow our counsellor to contact you about this enquiry.',
        ]);

        $returnUrl = $request->string('return_to')->toString() ?: '/contact#enquiry';

        if ($validator->fails()) {
            return redirect($returnUrl)->withErrors($validator)->withInput();
        }

        if ($request->filled('website')) {
            return redirect($returnUrl)
                ->with('enquiry_success', 'Thank you. Our Indore counselling team will contact you shortly.');
        }

        $data = $validator->validated();

        $this->enquiries->store([
            'destination' => $data['source_context'],
            'full_name' => $data['full_name'],
            'email' => $data['email'],
            'phone' => $data['phone'],
            'city' => 'Not provided',
            'study_level' => 'Not sure yet',
            'preferred_intake' => 'Not sure yet',
            'preferred_course' => null,
            'english_test' => 'Not sure yet',
            'message' => 'Submitted through the detail-page hero form.',
            'source_page' => strtok($returnUrl, '#'),
            ...$this->trackingAttributes($request),
            'created_at' => now(),
            'updated_at' => now(),
        ], $data);

        $this->recordConversion($request, strtok($returnUrl, '#'), $data['source_context']);

        return redirect($returnUrl)
            ->with('enquiry_success', 'Thank you. Our Indore counselling team will contact you shortly.');
    }

    /**
     * Store an enquiry from the Study in Dubai landing page.
     */
    public function storeDubai(Request $request): RedirectResponse
    {
        return $this->storeDubaiLead($request, DubaiPage::PUBLIC_PATH, 'Dubai landing page enquiry');
    }

    /**
     * Store an enquiry from the influencer copy of the Dubai page as an influencer marketing lead.
     */
    public function storeDubaiInfluencer(Request $request): RedirectResponse
    {
        return $this->storeDubaiLead($request, DubaiPage::INFLUENCER_PATH, DubaiPage::INFLUENCER_SOURCE_FORM);
    }

    private function storeDubaiLead(Request $request, string $sourcePage, string $sourceForm): RedirectResponse
    {
        $returnUrl = $sourcePage.'#contact';

        if ($request->filled('website')) {
            return redirect($returnUrl)
                ->with('enquiry_success', 'Thank you. Our Indore counselling team will contact you shortly.');
        }

        $validator = Validator::make($request->all(), [
            'full_name' => ['required', 'string', 'max:120'],
            'email' => ['required', 'email:rfc', 'max:160'],
            'phone' => ['required', 'string', 'max:24', new ValidEnquiryPhone],
            'city' => ['nullable', 'string', 'max:100'],
            'study_level' => ['required', Rule::in(['Undergraduate', 'Postgraduate', 'Not sure yet'])],
            'preferred_intake' => ['required', Rule::in(['September intake', 'January intake', 'May intake', 'Not sure yet'])],
            'budget' => ['required', Rule::in(DubaiPage::BUDGETS)],
            'time_slot' => ['required', 'string', 'max:32'],
            'preferred_course' => ['nullable', 'string', 'max:160'],
            'message' => ['nullable', 'string', 'max:1200'],
            'consent' => ['accepted'],
            'website' => ['nullable', 'max:0'],
        ], [
            'phone.regex' => 'Enter a valid phone number using digits and standard phone symbols.',
            'consent.accepted' => 'Please allow our counsellor to contact you about this enquiry.',
            'budget.required' => 'Please choose your approximate budget.',
            'time_slot.required' => 'Please choose an available counselling time.',
            'time_slot.in' => 'That counselling time is no longer available. Please choose another slot.',
        ]);

        if ($validator->fails()) {
            return redirect($returnUrl)->withErrors($validator)->withInput();
        }

        $data = $validator->validated();

        try {
            $this->dubaiSlots->reserve($data['time_slot'], fn (): int => $this->enquiries->store([
                'destination' => DubaiPage::DESTINATION,
                'full_name' => $data['full_name'],
                'email' => $data['email'],
                'phone' => $data['phone'],
                'city' => filled($data['city'] ?? null) ? $data['city'] : 'Not provided',
                'study_level' => $data['study_level'],
                'preferred_intake' => $data['preferred_intake'],
                'preferred_time_slot' => $data['time_slot'],
                'preferred_course' => $data['preferred_course'] ?? null,
                'english_test' => 'Not sure yet',
                'message' => trim('Approx. yearly budget: '.$data['budget'].'
Preferred counselling time: '.$data['time_slot'].'
'.($data['message'] ?? '')),
                'source_page' => $sourcePage,
                'source_form' => $sourceForm,
                ...$this->trackingAttributes($request),
                'created_at' => now(),
                'updated_at' => now(),
            ], $data));
        } catch (ValidationException $exception) {
            return redirect($returnUrl)->withErrors($exception->errors())->withInput();
        }

        $this->recordConversion($request, $sourcePage, DubaiPage::DESTINATION);

        return redirect($returnUrl)
            ->with('enquiry_success', 'Thank you. Our Indore counselling team will contact you shortly.')
            ->with('dubai_lead', true);
    }

    private function store(Request $request, string $slug, string $destinationName, ?string $returnUrl = null): RedirectResponse
    {
        $returnUrl ??= "/destinations/{$slug}#contact";

        if ($request->filled('website')) {
            return redirect($returnUrl)
                ->with('enquiry_success', 'Thank you. Our Indore counselling team will contact you shortly.');
        }

        $validator = Validator::make($request->all(), [
            'full_name' => ['required', 'string', 'max:120'],
            'email' => ['required', 'email:rfc', 'max:160'],
            'phone' => ['required', 'string', 'max:24', new ValidEnquiryPhone],
            'city' => ['required', 'string', 'max:100'],
            'study_level' => ['required', Rule::in(['Undergraduate', 'Postgraduate', 'Diploma or pathway', 'Research', 'Not sure yet'])],
            'preferred_intake' => ['required', Rule::in(['Next available intake', 'February intake', 'July intake', 'October intake', 'Not sure yet'])],
            'preferred_course' => ['nullable', 'string', 'max:160'],
            'english_test' => ['required', Rule::in(['IELTS', 'PTE', 'TOEFL', 'Planning to take a test', 'Not sure yet'])],
            'message' => ['nullable', 'string', 'max:1200'],
            'consent' => ['accepted'],
            'website' => ['nullable', 'max:0'],
        ], [
            'phone.regex' => 'Enter a valid phone number using digits and standard phone symbols.',
            'consent.accepted' => 'Please allow our counsellor to contact you about this enquiry.',
        ]);

        if ($validator->fails()) {
            return redirect($returnUrl)
                ->withErrors($validator)
                ->withInput();
        }

        $data = $validator->validated();

        $this->enquiries->store([
            'destination' => $destinationName,
            'full_name' => $data['full_name'],
            'email' => $data['email'],
            'phone' => $data['phone'],
            'city' => $data['city'],
            'study_level' => $data['study_level'],
            'preferred_intake' => $data['preferred_intake'],
            'preferred_course' => $data['preferred_course'] ?? null,
            'english_test' => $data['english_test'],
            'message' => $data['message'] ?? null,
            'source_page' => $slug === 'contact' ? '/contact' : "/destinations/{$slug}",
            ...$this->trackingAttributes($request),
            'created_at' => now(),
            'updated_at' => now(),
        ], $data);

        $this->recordConversion($request, $slug === 'contact' ? '/contact' : "/destinations/{$slug}", $destinationName);

        return redirect($returnUrl)
            ->with('enquiry_success', 'Thank you. Our Indore counselling team will contact you shortly.');
    }

    /** @return array{source: string, utm_source: ?string, utm_medium: ?string, utm_campaign: ?string} */
    private function trackingAttributes(Request $request): array
    {
        return [
            'source' => 'website',
            'utm_source' => $this->limited($request->input('utm_source'), 120),
            'utm_medium' => $this->limited($request->input('utm_medium'), 120),
            'utm_campaign' => $this->limited($request->input('utm_campaign'), 180),
        ];
    }

    private function recordConversion(Request $request, string $path, string $label): void
    {
        DB::table('site_events')->insert([
            'event_type' => 'form_submit',
            'path' => $path,
            'label' => $label,
            'target' => null,
            'referrer_domain' => null,
            'utm_source' => $this->limited($request->input('utm_source'), 120),
            'utm_medium' => $this->limited($request->input('utm_medium'), 120),
            'utm_campaign' => $this->limited($request->input('utm_campaign'), 180),
            'visitor_hash' => hash_hmac('sha256', $request->ip().'|'.mb_substr((string) $request->userAgent(), 0, 180), (string) config('app.key')),
            'session_hash' => filled($request->input('analytics_session_id'))
                ? hash_hmac('sha256', (string) $request->input('analytics_session_id'), (string) config('app.key'))
                : null,
            'created_at' => now(),
            'updated_at' => now(),
        ]);
    }

    private function limited(mixed $value, int $length): ?string
    {
        return is_string($value) && trim($value) !== '' ? mb_substr(trim($value), 0, $length) : null;
    }
}
