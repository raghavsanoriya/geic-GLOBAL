<?php

namespace Tests\Feature;

use App\Models\CmsPageState;
use App\Models\SiteContent;
use App\Models\User;
use App\Support\DubaiPage;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class DubaiLandingPageTest extends TestCase
{
    use RefreshDatabase;

    public function test_dubai_page_renders_default_content_and_form(): void
    {
        $this->get('/dubai')
            ->assertOk()
            ->assertSee('Study In Dubai With')
            ->assertSee('From First Call To Landing In Dubai')
            ->assertSee('Preferred counselling time')
            ->assertSee('10:30 - 11:30')
            ->assertSee('12:00 - 12:30')
            ->assertSee('Full')
            ->assertSee('action="'.route('dubai.enquire').'"', false)
            ->assertDontSee('fbevents.js');
    }

    public function test_trailing_slash_bridge_path_redirects_to_the_page(): void
    {
        $this->get('/_geic_release/dubai?utm_source=facebook&gclid=abc')->assertRedirect('/dubai?gclid=abc&utm_source=facebook');
    }

    public function test_published_cms_values_override_text_and_control_sections(): void
    {
        $this->publish([
            'hero_title' => 'Your Dubai Degree Starts With',
            'sections' => "hero\nfaq\ncontact",
            'faqs' => 'Is there a new intake? | Yes, ask our counsellor.',
        ]);

        $this->get('/dubai')
            ->assertOk()
            ->assertSee('Your Dubai Degree Starts With')
            ->assertSee('Is there a new intake?')
            ->assertDontSee('From First Call To Landing In Dubai')
            ->assertDontSee('Real Students. Real Google Reviews.');
    }

    public function test_form_is_replaced_by_confirmation_after_a_successful_enquiry(): void
    {
        $this->withSession(['enquiry_success' => 'Thank you. Our Indore counselling team will contact you shortly.'])
            ->get('/dubai')
            ->assertOk()
            ->assertSee('Thank you!')
            ->assertSee('data-enquiry-done', false)
            ->assertDontSee('action="'.route('dubai.enquire').'"', false);
    }

    public function test_array_query_values_do_not_break_the_page(): void
    {
        $this->get('/dubai?utm_source[]=x&utm_campaign[]=y')->assertOk()->assertSee('Study In Dubai With');
    }

    public function test_a_single_dash_hides_an_optional_field(): void
    {
        $this->publish(['internships_note' => '-', 'highlights' => '-']);

        $this->get('/dubai')
            ->assertOk()
            ->assertDontSee('Graduation ke time aapke paas')
            ->assertDontSee('marquee-section style-header', false);
    }

    public function test_dubai_page_is_listed_in_the_cms_editor(): void
    {
        $editor = $this->admin(['admin_permissions' => ['content.manage', 'media.manage']]);

        $this->actingAs($editor)
            ->get(route('admin.pages.edit', DubaiPage::PAGE_KEY))
            ->assertOk()
            ->assertSee('Sections shown, in order');
    }

    public function test_dubai_enquiry_is_stored_for_the_crm_with_campaign_values(): void
    {
        $this->post(route('dubai.enquire'), [
            'full_name' => 'Dubai Student',
            'email' => 'dubai.student@example.com',
            'phone' => '+91 98765 43210',
            'city' => 'Indore',
            'study_level' => 'Postgraduate',
            'preferred_intake' => 'September intake',
            'budget' => '₹15–25 Lakhs – Preferred University Options',
            'time_slot' => '10:30 - 11:30',
            'preferred_course' => 'MBA',
            'message' => 'Please call me.',
            'consent' => '1',
            'utm_source' => 'facebook',
            'utm_campaign' => 'dubai-leads',
            'preferred_time_slot' => '10:30 - 11:30',
        ])
            ->assertRedirect('/dubai#contact')
            ->assertSessionHas('enquiry_success')
            ->assertSessionHas('dubai_lead', true);

        $this->assertDatabaseHas('counselling_enquiries', [
            'destination' => 'Dubai & UAE',
            'email' => 'dubai.student@example.com',
            'source_page' => '/dubai',
            'source_form' => 'Dubai landing page enquiry',
            'utm_source' => 'facebook',
            'utm_campaign' => 'dubai-leads',
            'message' => 'Approx. yearly budget: ₹15–25 Lakhs – Preferred University Options
Preferred counselling time: 10:30 - 11:30
Please call me.',
        ]);
        $enquiryId = DB::table('counselling_enquiries')->where('email', 'dubai.student@example.com')->value('id');
        $this->assertDatabaseHas('dubai_counselling_bookings', ['enquiry_id' => $enquiryId]);
        $this->assertDatabaseHas('site_events', ['event_type' => 'form_submit', 'path' => '/dubai', 'label' => 'Dubai & UAE']);
    }

    public function test_slot_becomes_full_after_fifteen_bookings(): void
    {
        $slot = DB::table('dubai_counselling_slots')->where('slot', '10:30 - 11:30')->first();

        foreach (range(1, 14) as $number) {
            $enquiryId = DB::table('counselling_enquiries')->insertGetId([
                'destination' => DubaiPage::DESTINATION, 'full_name' => "Booked Student {$number}",
                'email' => "booked{$number}@example.com", 'phone' => '900000'.str_pad((string) $number, 4, '0', STR_PAD_LEFT),
                'city' => 'Indore', 'study_level' => 'Postgraduate', 'preferred_intake' => 'September intake',
                'preferred_time_slot' => $slot->slot, 'english_test' => 'Not sure yet', 'source_page' => DubaiPage::PUBLIC_PATH,
                'source' => 'website', 'metadata' => '{}', 'created_at' => now(), 'updated_at' => now(),
            ]);
            DB::table('dubai_counselling_bookings')->insert(['slot_id' => $slot->id, 'enquiry_id' => $enquiryId, 'created_at' => now(), 'updated_at' => now()]);
        }

        $this->get('/dubai')->assertOk()->assertSee('1 spots left');

        $payload = [
            'full_name' => 'Fifteenth Student', 'email' => 'fifteenth@example.com', 'phone' => '+91 98765 43210',
            'study_level' => 'Postgraduate', 'preferred_intake' => 'September intake', 'budget' => DubaiPage::BUDGETS[0],
            'time_slot' => $slot->slot, 'consent' => '1',
        ];

        $this->post(route('dubai.enquire'), $payload)->assertSessionHasNoErrors()->assertSessionHas('dubai_lead', true);
        $this->assertSame(15, DB::table('dubai_counselling_bookings')->where('slot_id', $slot->id)->count());
        $this->get('/dubai')->assertOk()->assertSee('Full');

        $this->post(route('dubai.enquire'), [...$payload, 'email' => 'sixteenth@example.com'])
            ->assertRedirect('/dubai#contact')->assertSessionHasErrors('time_slot');
        $this->assertSame(15, DB::table('dubai_counselling_bookings')->where('slot_id', $slot->id)->count());
    }

    public function test_dubai_enquiry_requires_contact_details_and_consent(): void
    {
        $this->post(route('dubai.enquire'), [])
            ->assertRedirect('/dubai#contact')
            ->assertSessionHasErrors(['full_name', 'email', 'phone', 'study_level', 'preferred_intake', 'budget', 'time_slot', 'consent']);

        $this->assertDatabaseMissing('counselling_enquiries', ['source_page' => '/dubai']);
    }

    public function test_full_dubai_counselling_slots_cannot_be_submitted(): void
    {
        $this->post(route('dubai.enquire'), [
            'full_name' => 'Dubai Student',
            'email' => 'dubai.student@example.com',
            'phone' => '+91 98765 43210',
            'study_level' => 'Postgraduate',
            'preferred_intake' => 'September intake',
            'budget' => '₹15–25 Lakhs – Preferred University Options',
            'time_slot' => '12:00 - 12:30',
            'consent' => '1',
        ])
            ->assertRedirect('/dubai#contact')
            ->assertSessionHasErrors(['time_slot']);

        $this->assertDatabaseMissing('counselling_enquiries', ['source_page' => '/dubai']);
    }

    public function test_honeypot_submissions_are_not_stored_or_tracked(): void
    {
        $this->post(route('dubai.enquire'), [
            'full_name' => 'Bot',
            'email' => 'bot@example.com',
            'phone' => '+91 98765 43210',
            'study_level' => 'Postgraduate',
            'preferred_intake' => 'September intake',
            'consent' => '1',
            'website' => 'https://spam.example',
        ])->assertRedirect('/dubai#contact')->assertSessionMissing('dubai_lead');

        $this->assertDatabaseMissing('counselling_enquiries', ['source_page' => '/dubai']);
    }

    public function test_tracking_page_requires_ads_manage_permission(): void
    {
        $counsellor = $this->admin(['admin_role' => 'counsellor', 'admin_permissions' => ['enquiries.view']]);
        $adsManager = $this->admin(['admin_permissions' => ['ads.view', 'ads.manage', 'enquiries.view']]);

        $this->actingAs($counsellor)->get(route('admin.dubai-tracking.edit'))->assertForbidden();
        $this->actingAs($adsManager)->get(route('admin.dubai-tracking.edit'))
            ->assertOk()
            ->assertSee('Dubai lead tracking')
            ->assertSee('Dubai enquiries')
            ->assertSee('All study levels');
    }

    public function test_admin_can_adjust_capacity_block_and_add_slots(): void
    {
        $manager = $this->admin(['admin_permissions' => ['ads.view', 'ads.manage', 'enquiries.view']]);
        $slot = DB::table('dubai_counselling_slots')->where('slot', '10:30 - 11:30')->first();

        $this->actingAs($manager)->put(route('admin.dubai-tracking.slots.update'), [
            'slots' => [[
                'id' => $slot->id, 'slot' => $slot->slot, 'capacity' => 20, 'is_blocked' => '1',
            ]],
            'new_slot' => '4:00 - 4:30', 'new_capacity' => 12,
        ])->assertRedirect()->assertSessionHas('status');

        $this->assertDatabaseHas('dubai_counselling_slots', ['id' => $slot->id, 'capacity' => 20, 'is_blocked' => true]);
        $this->assertDatabaseHas('dubai_counselling_slots', ['slot' => '4:00 - 4:30', 'capacity' => 12, 'is_blocked' => false]);
        $this->get('/dubai')->assertOk()->assertSee('4:00 - 4:30')->assertSee('12 spots left');

        $this->post(route('dubai.enquire'), [
            'full_name' => 'New Slot Student', 'email' => 'newslot@example.com', 'phone' => '+91 98765 43210',
            'study_level' => 'Postgraduate', 'preferred_intake' => 'September intake', 'budget' => DubaiPage::BUDGETS[0],
            'time_slot' => '4:00 - 4:30', 'consent' => '1',
        ])->assertSessionHasNoErrors()->assertSessionHas('dubai_lead', true);
        $this->assertDatabaseHas('counselling_enquiries', ['email' => 'newslot@example.com', 'preferred_time_slot' => '4:00 - 4:30']);
    }

    public function test_tracking_page_filters_dubai_leads_and_flags_duplicates(): void
    {
        $lead = fn (string $name, string $email, string $phone, ?string $source, string $level = 'Postgraduate', string $budget = '₹10–15 Lakhs – Value-for-Money Universities') => DB::table('counselling_enquiries')->insert([
            'destination' => 'Dubai & UAE', 'full_name' => $name, 'email' => $email, 'phone' => $phone, 'city' => 'Indore',
            'study_level' => $level, 'preferred_intake' => 'September intake', 'english_test' => 'Not sure yet',
            'message' => 'Approx. yearly budget: '.$budget, 'source_page' => '/dubai', 'source' => 'website',
            'utm_source' => $source, 'metadata' => '{}', 'created_at' => now(), 'updated_at' => now(),
        ]);
        $lead('Repeat Student', 'repeat@example.com', '9000000001', 'fb');
        $lead('Repeat Student', 'repeat@example.com', '9000000001', 'fb');
        $lead('Instagram Student', 'insta@example.com', '9000000002', 'ig', 'Undergraduate', '₹6–10 Lakhs – Budget-Friendly Universities');
        $lead('Direct Student', 'direct@example.com', '9000000003', null);

        $manager = $this->admin(['admin_permissions' => ['ads.view', 'ads.manage', 'enquiries.view']]);
        $url = fn (array $query) => route('admin.dubai-tracking.edit', $query);

        // The admin header lists recent lead names on every page, so check the table's own count and rows.
        $table = function (array $query) use ($manager, $url): array {
            $html = $this->actingAs($manager)->get($url($query))->assertOk()->getContent();
            preg_match('~<span>(\d+) leads? found</span>~', $html, $count);
            preg_match_all('~<td>([A-Za-z ]+ Student)~', $html, $names);

            return [(int) ($count[1] ?? -1), array_values(array_unique($names[1]))];
        };

        $this->assertSame([1, ['Instagram Student']], $table(['source' => 'ig']));
        $this->assertSame([1, ['Direct Student']], $table(['source' => 'direct']));
        $this->assertSame([1, ['Instagram Student']], $table(['q' => 'insta@']));
        $this->assertSame([1, ['Instagram Student']], $table(['level' => 'Undergraduate']));
        $this->assertSame([1, ['Instagram Student']], $table(['budget' => '₹6–10 Lakhs – Budget-Friendly Universities']));
        $this->assertSame([2, ['Repeat Student']], $table(['dup' => 'duplicates']));
        $this->assertSame(3, $table(['dup' => 'unique'])[0]);
        $this->actingAs($manager)->get($url(['dup' => 'duplicates']))->assertSee('Repeat ×2');
        $this->actingAs($manager)->get($url(['source' => ['x']]))->assertOk();
    }

    public function test_export_downloads_only_filtered_dubai_leads(): void
    {
        $insert = fn (string $name, string $email, ?string $source) => DB::table('counselling_enquiries')->insert([
            'destination' => 'Dubai & UAE', 'full_name' => $name, 'email' => $email, 'phone' => '9'.random_int(100000000, 999999999), 'city' => 'Indore',
            'study_level' => 'Postgraduate', 'preferred_intake' => 'September intake', 'english_test' => 'Not sure yet',
            'message' => "Approx. yearly budget: ₹10–15 Lakhs – Value-for-Money Universities\nCall after 6pm", 'source_page' => '/dubai',
            'source' => 'website', 'utm_source' => $source, 'metadata' => '{}', 'created_at' => now(), 'updated_at' => now(),
        ]);
        $insert('Facebook Student', 'fb@example.com', 'fb');
        $insert('=Formula Student', 'direct@example.com', null);

        $exporter = $this->admin(['admin_permissions' => ['ads.view', 'ads.manage', 'enquiries.view', 'enquiries.export']]);
        $response = $this->actingAs($exporter)->get(route('admin.dubai-tracking.export', ['source' => 'fb']));
        $response->assertOk()->assertHeader('Content-Type', 'text/csv; charset=UTF-8');
        $csv = $response->streamedContent();

        $this->assertStringContainsString('Facebook Student', $csv);
        $this->assertStringContainsString('₹10–15 Lakhs – Value-for-Money Universities', $csv);
        $this->assertStringContainsString('Call after 6pm', $csv);
        $this->assertStringNotContainsString('Formula Student', $csv);

        $all = $this->actingAs($exporter)->get(route('admin.dubai-tracking.export'))->streamedContent();
        $this->assertStringContainsString("'=Formula Student", $all);

        $noExport = $this->admin(['admin_role' => 'ads_manager', 'admin_permissions' => ['ads.view', 'ads.manage', 'enquiries.view']]);
        $this->actingAs($noExport)->get(route('admin.dubai-tracking.export'))->assertForbidden();
        $this->actingAs($noExport)->get(route('admin.dubai-tracking.edit'))->assertDontSee('Export CSV');
    }

    public function test_enabled_tracking_renders_pixel_and_lead_event_only_after_saved_enquiry(): void
    {
        $adsManager = $this->admin(['admin_permissions' => ['ads.view', 'ads.manage']]);

        $this->actingAs($adsManager)->put(route('admin.dubai-tracking.update'), [
            'enabled' => '1',
            'meta_pixel_id' => '123456789012345',
            'google_ads_id' => 'aw-987654321',
            'google_ads_conversion_label' => 'AbC-123_x',
        ])->assertRedirect()->assertSessionHas('status');

        $this->assertSame('1', SiteContent::valuesForPage(DubaiPage::TRACKING_KEY)['enabled']);
        $this->assertSame('AW-987654321', SiteContent::valuesForPage(DubaiPage::TRACKING_KEY)['google_ads_id']);

        $this->get('/dubai')
            ->assertOk()
            ->assertSee('fbevents.js')
            ->assertSee('"123456789012345"', false)
            ->assertSee('gtag/js?id=AW-987654321', false)
            ->assertDontSee("fbq('track', 'Lead'", false);

        $this->withSession(['dubai_lead' => true])->get('/dubai')->assertSee("fbq('track', 'Lead'", false);
    }

    public function test_tracking_cannot_be_enabled_without_a_provider_id(): void
    {
        $adsManager = $this->admin(['admin_permissions' => ['ads.view', 'ads.manage']]);

        $this->actingAs($adsManager)
            ->put(route('admin.dubai-tracking.update'), ['enabled' => '1'])
            ->assertSessionHasErrors('enabled');

        $this->get('/dubai')->assertDontSee('fbevents.js');
    }

    public function test_tracking_form_suggests_expo_ids_until_dubai_is_saved(): void
    {
        SiteContent::query()->create(['page_key' => 'integration.expo_tracking', 'field_key' => 'meta_pixel_id', 'label' => 'Meta Pixel Id', 'type' => 'text', 'value' => '555555555555', 'published_value' => '555555555555']);
        $adsManager = $this->admin(['admin_permissions' => ['ads.view', 'ads.manage']]);

        $this->actingAs($adsManager)->get(route('admin.dubai-tracking.edit'))
            ->assertOk()
            ->assertSee('555555555555')
            ->assertSee('pre-filled from');

        $this->get('/dubai')->assertDontSee('fbevents.js');
    }

    /** @param array<string, string> $values */
    private function publish(array $values): void
    {
        foreach ($values as $key => $value) {
            SiteContent::query()->create([
                'page_key' => DubaiPage::PAGE_KEY,
                'field_key' => $key,
                'label' => $key,
                'type' => 'textarea',
                'value' => $value,
                'published_value' => $value,
            ]);
        }

        CmsPageState::query()->create(['page_key' => DubaiPage::PAGE_KEY, 'status' => 'published', 'published_at' => now()]);
    }

    private function admin(array $overrides = []): User
    {
        return User::factory()->create(array_merge([
            'password' => Hash::make('password'),
            'is_admin' => true,
            'is_active' => true,
            'admin_role' => 'super_admin',
            'admin_permissions' => [],
        ], $overrides));
    }
}
