<?php

namespace App\Http\Controllers;

use App\Support\DubaiCounsellingSlots;
use App\Support\DubaiPage;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class DubaiPageController extends Controller
{
    /**
     * Send the release-bridge path back to /dubai, keeping campaign parameters.
     */
    public function canonical(Request $request): RedirectResponse
    {
        return $this->redirectWithQuery($request, DubaiPage::PUBLIC_PATH);
    }

    /**
     * Send the release-bridge path back to the influencer copy, keeping campaign parameters.
     */
    public function influencerCanonical(Request $request): RedirectResponse
    {
        return $this->redirectWithQuery($request, DubaiPage::INFLUENCER_PATH);
    }

    /**
     * Render the CMS-driven Study in Dubai landing page.
     */
    public function show(DubaiCounsellingSlots $slots): View
    {
        return $this->render($slots, route('dubai.enquire'), DubaiPage::PUBLIC_PATH);
    }

    /**
     * Render the influencer copy of the Dubai page; its enquiries are stored as influencer marketing leads.
     */
    public function influencer(DubaiCounsellingSlots $slots): View
    {
        return $this->render($slots, route('dubai-influencer.enquire'), DubaiPage::INFLUENCER_PATH);
    }

    private function render(DubaiCounsellingSlots $slots, string $enquireUrl, string $canonicalPath): View
    {
        $tracking = DubaiPage::tracking();
        $page = DubaiPage::content();
        $page['counsellingSlots'] = $slots->all();

        return view('dubai.show', [
            'page' => $page,
            'enquireUrl' => $enquireUrl,
            'canonicalUrl' => url($canonicalPath),
            'tracking' => [
                'enabled' => $tracking['enabled'] === '1',
                'metaPixelId' => $tracking['meta_pixel_id'],
                'googleAdsId' => $tracking['google_ads_id'],
                'googleAdsConversionLabel' => $tracking['google_ads_conversion_label'],
            ],
        ]);
    }

    private function redirectWithQuery(Request $request, string $path): RedirectResponse
    {
        $query = $request->getQueryString();

        return redirect($path.($query ? '?'.$query : ''), 301);
    }
}
