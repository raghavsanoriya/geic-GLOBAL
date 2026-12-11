<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class DubaiInfluencerPageTest extends TestCase
{
    use RefreshDatabase;

    public function test_influencer_copy_renders_the_dubai_page_with_its_own_form(): void
    {
        $this->get('/dubai-copy')
            ->assertOk()
            ->assertSee('Study In Dubai With')
            ->assertSee('action="'.route('dubai-copy.enquire').'"', false)
            ->assertDontSee('action="'.route('dubai.enquire').'"', false)
            ->assertSee('<link rel="canonical" href="'.url('/dubai-copy').'">', false);
    }

    public function test_trailing_slash_bridge_path_redirects_to_the_influencer_copy(): void
    {
        $this->get('/_geic_release/dubai-copy?utm_source=instagram')->assertRedirect('/dubai-copy?utm_source=instagram');
    }

    public function test_influencer_enquiry_is_stored_as_an_influencer_marketing_lead(): void
    {
        $this->post(route('dubai-copy.enquire'), $this->enquiry(['utm_source' => 'instagram']))
            ->assertRedirect('/dubai-copy#contact')
            ->assertSessionHas('enquiry_success')
            ->assertSessionHas('dubai_lead', true);

        $this->assertDatabaseHas('counselling_enquiries', [
            'destination' => 'Dubai & UAE',
            'email' => 'influencer.lead@example.com',
            'source_page' => '/dubai-copy',
            'source_form' => 'Influencer marketing lead',
            'utm_source' => 'instagram',
        ]);
        $enquiryId = DB::table('counselling_enquiries')->where('email', 'influencer.lead@example.com')->value('id');
        $this->assertDatabaseHas('dubai_counselling_bookings', ['enquiry_id' => $enquiryId]);
    }

    public function test_invalid_influencer_enquiry_returns_to_the_influencer_copy(): void
    {
        $this->post(route('dubai-copy.enquire'), $this->enquiry(['email' => '', 'consent' => '']))
            ->assertRedirect('/dubai-copy#contact')
            ->assertSessionHasErrors(['email', 'consent']);

        $this->assertDatabaseCount('counselling_enquiries', 0);
    }

    public function test_influencer_leads_page_lists_only_influencer_leads(): void
    {
        $this->post(route('dubai-copy.enquire'), $this->enquiry());
        $this->post(route('dubai.enquire'), $this->enquiry(['full_name' => 'Main Campaign Lead', 'email' => 'main.lead@example.com', 'phone' => '+91 91234 56789']));

        $response = $this->actingAs($this->admin(['admin_role' => 'counsellor', 'admin_permissions' => ['enquiries.view']]))
            ->get(route('admin.influencer-leads'))
            ->assertOk()
            ->assertSee('Influencer Marketing Leads')
            ->assertViewHas('total', 1);

        $listedNames = collect($response->viewData('enquiries')->items())->pluck('full_name')->all();
        $this->assertSame(['Priya Sharma'], $listedNames);
    }

    public function test_influencer_leads_page_requires_enquiry_access(): void
    {
        $this->actingAs($this->admin(['admin_role' => 'counsellor', 'admin_permissions' => ['content.manage']]))
            ->get(route('admin.influencer-leads'))
            ->assertForbidden();
    }

    /**
     * @param  array<string, string>  $overrides
     * @return array<string, string>
     */
    private function enquiry(array $overrides = []): array
    {
        return array_merge([
            'full_name' => 'Priya Sharma',
            'email' => 'influencer.lead@example.com',
            'phone' => '+91 98765 43210',
            'city' => 'Indore',
            'study_level' => 'Undergraduate',
            'preferred_intake' => 'September intake',
            'budget' => '₹10–15 Lakhs – Value-for-Money Universities',
            'time_slot' => '10:30 - 11:30',
            'consent' => '1',
        ], $overrides);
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
