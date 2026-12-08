@extends('admin.layout')

@section('title', 'Dubai lead tracking | Trans Globe Indore LMS')
@section('crumb', 'Dubai lead tracking')
@section('backUrl', route('admin.ads.index'))
@section('backLabel', 'Back to ads & attribution')

@push('styles')
<style>
    .dubai-tracking{display:grid;grid-template-columns:minmax(0,1.2fr) minmax(280px,.8fr);align-items:start;gap:20px}.dubai-tracking__form{display:grid;gap:20px;padding:24px}.dubai-tracking h2{margin:0;color:var(--admin-ink);font-size:17px;letter-spacing:-.035em}.dubai-tracking p{margin:7px 0 0;color:var(--admin-muted);font-size:12px;line-height:1.55}.dubai-tracking__fields{display:grid;gap:16px;padding-top:2px}.dubai-tracking__field{display:grid;gap:7px}.dubai-tracking__field label{color:var(--admin-ink);font-size:12px;font-weight:800}.dubai-tracking__field small{color:#8290a8;font-size:10px;line-height:1.45}.dubai-tracking__error{color:#b01e2a!important;font-weight:700}.dubai-tracking__status{display:flex;align-items:flex-start;gap:12px;padding:15px;border:1px solid #f0d1d4;border-radius:12px;background:#fff7f8}.dubai-tracking__status.is-enabled{border-color:#bce8d5;background:#f2fcf7}.dubai-tracking__status-icon{display:grid;width:29px;height:29px;place-items:center;flex:0 0 29px;border-radius:50%;background:#fee5e7;color:#bd2530;font-size:12px;font-weight:900}.dubai-tracking__status.is-enabled .dubai-tracking__status-icon{background:#d7f5e8;color:#16835c}.dubai-tracking__status strong{display:block;color:var(--admin-ink);font-size:12px}.dubai-tracking__status div span{display:block;margin-top:2px;color:var(--admin-muted);font-size:10px;line-height:1.45}.dubai-tracking__switch{display:flex;align-items:flex-start;justify-content:space-between;gap:14px;padding:16px;border:1px solid var(--admin-line);border-radius:12px;background:#fbfcff}.dubai-tracking__switch strong{display:block;color:var(--admin-ink);font-size:12px}.dubai-tracking__switch span{display:block;margin-top:3px;color:var(--admin-muted);font-size:10px;line-height:1.45}.dubai-tracking__switch input{width:20px;height:20px;accent-color:var(--admin-primary)}.dubai-tracking__actions{display:flex;align-items:center;justify-content:space-between;gap:14px;padding-top:4px}.dubai-tracking__actions small{max-width:370px;color:#8290a8;font-size:10px;line-height:1.45}.dubai-tracking__info{display:grid;gap:15px;padding:22px}.dubai-tracking__step{display:grid;grid-template-columns:27px 1fr;gap:10px}.dubai-tracking__step span{display:grid;width:27px;height:27px;place-items:center;border-radius:9px;background:var(--admin-primary-soft);color:var(--admin-primary-dark);font-size:11px;font-weight:900}.dubai-tracking__step strong{display:block;color:var(--admin-ink);font-size:12px}.dubai-tracking__step p{margin-top:2px}.dubai-tracking__links{display:flex;flex-wrap:wrap;gap:10px}.dubai-tracking__hint{padding:12px 14px;border-radius:10px;background:#f4f8ff;color:#41516b;font-size:11px;line-height:1.5}.dubai-stats{display:grid;grid-template-columns:repeat(3,minmax(0,1fr));gap:14px;margin-bottom:20px}.dubai-stats .panel{padding:18px 20px}.dubai-stats span{display:block;color:var(--admin-muted);font-size:11px;font-weight:700}.dubai-stats strong{display:block;margin-top:6px;color:var(--admin-ink);font-size:26px;letter-spacing:-.04em}.dubai-slots{margin-bottom:20px;padding:22px}.dubai-slots__head{display:flex;align-items:start;justify-content:space-between;gap:16px;margin-bottom:16px}.dubai-slots__head h2{margin:0;font-size:17px}.dubai-slots__head p{margin:5px 0 0;color:var(--admin-muted);font-size:11px}.dubai-slots__grid{display:grid;gap:10px}.dubai-slot-row{display:grid;grid-template-columns:minmax(150px,1fr) 90px 110px auto auto;align-items:center;gap:10px;padding:10px;border:1px solid var(--admin-line);border-radius:12px;background:#fbfcff}.dubai-slot-row .input{min-height:40px}.dubai-slot-count{color:var(--admin-muted);font-size:11px;font-weight:700}.dubai-slot-toggle,.dubai-slot-delete{display:flex;align-items:center;gap:6px;color:var(--admin-ink);font-size:11px;font-weight:700}.dubai-slot-new{display:grid;grid-template-columns:minmax(150px,1fr) 110px auto;gap:10px;margin-top:12px;padding-top:14px;border-top:1px solid var(--admin-line)}.dubai-slot-note{margin-top:10px;color:var(--admin-muted);font-size:10px}.dubai-leads{margin-top:20px;padding:22px;overflow-x:auto}.dubai-leads table{width:100%;border-collapse:collapse;font-size:12px}.dubai-leads th{padding:10px 8px;border-bottom:1px solid var(--admin-line);color:var(--admin-muted);font-size:10px;letter-spacing:.06em;text-align:left;text-transform:uppercase}.dubai-leads td{padding:12px 8px;border-bottom:1px solid var(--admin-line);color:var(--admin-ink);vertical-align:top}.dubai-leads td small{display:block;color:var(--admin-muted)}.dubai-leads__head{display:flex;align-items:baseline;justify-content:space-between;gap:12px;margin-bottom:14px}.dubai-leads__head span{color:var(--admin-muted);font-size:12px;font-weight:700}.dubai-leads__meta{display:flex;align-items:center;gap:14px}.dubai-export{display:inline-flex;align-items:center;gap:8px;min-height:38px}.dubai-export svg{width:16px;height:16px;fill:none;stroke:currentColor;stroke-width:2;stroke-linecap:round;stroke-linejoin:round}.dubai-export[aria-disabled=true]{opacity:.5;pointer-events:none}.dubai-leads__empty{padding:18px 0}.dubai-repeat{display:inline-flex;margin-left:8px;padding:3px 8px;border-radius:999px;background:#fff0f1;color:#bd1724;font-size:9px;font-weight:800;letter-spacing:.03em;text-transform:uppercase;vertical-align:middle}.dubai-filters{display:grid;grid-template-columns:minmax(200px,1.6fr) repeat(7,minmax(105px,1fr)) auto;gap:10px;margin-bottom:16px}.dubai-filters .input{min-height:42px;width:100%}.dubai-filters__actions{display:flex;align-items:center;gap:10px}.dubai-filters__actions .button{min-height:42px}.dubai-filters__reset{color:var(--admin-muted);font-size:12px;font-weight:700}.dubai-pagination{display:flex;flex-wrap:wrap;justify-content:center;gap:6px;padding:18px 0 4px}.dubai-pagination a,.dubai-pagination span{display:inline-flex;min-width:34px;height:34px;align-items:center;justify-content:center;padding:0 9px;border:1px solid #dfe6f0;border-radius:8px;color:#52627d;font-size:11px}.dubai-pagination .active{border-color:var(--admin-primary);background:var(--admin-primary);color:#fff}@media(max-width:1200px){.dubai-filters{grid-template-columns:repeat(3,minmax(0,1fr))}}@media(max-width:760px){.dubai-slot-row{grid-template-columns:1fr 90px}.dubai-slot-count,.dubai-slot-toggle,.dubai-slot-delete{grid-column:auto}.dubai-slot-new{grid-template-columns:1fr 100px}.dubai-slot-new .button{grid-column:1/-1}}@media(max-width:640px){.dubai-filters{grid-template-columns:1fr}.dubai-slot-row{grid-template-columns:1fr}.dubai-slot-new{grid-template-columns:1fr}}@media(max-width:960px){.dubai-tracking{grid-template-columns:1fr}.dubai-tracking__info{order:-1}.dubai-stats{grid-template-columns:1fr}}@media(max-width:560px){.dubai-tracking__form,.dubai-tracking__info{padding:18px}.dubai-tracking__actions{align-items:stretch;flex-direction:column}.dubai-tracking__actions .button{width:100%}}
</style>
@endpush

@section('content')
<section class="page-head"><div><span class="eyebrow">Advertising connection</span><h1>Dubai lead tracking</h1></div><p>Connect Meta or Google Ads to the Study in Dubai page at <a href="{{ $publicUrl }}" target="_blank" rel="noopener">{{ $publicUrl }}</a> and follow the leads it brings in.</p></section>

@if(session('status'))<div class="notice" role="status">{{ session('status') }}</div>@endif

@if($canViewLeads && $stats)
    <div class="dubai-stats">
        <div class="panel"><span>Total Dubai enquiries</span><strong>{{ number_format($stats['total']) }}</strong></div>
        <div class="panel"><span>Last 7 days</span><strong>{{ number_format($stats['week']) }}</strong></div>
        <div class="panel"><span>Today</span><strong>{{ number_format($stats['today']) }}</strong></div>
    </div>
@endif

<form class="panel dubai-slots" method="post" action="{{ route('admin.dubai-tracking.slots.update') }}">
    @csrf
    @method('PUT')
    <div class="dubai-slots__head"><div><h2>Counselling slot capacity</h2><p>Manage the times shown on the Dubai form. A slot automatically becomes full when confirmed bookings reach its capacity.</p></div><button class="button" type="submit">Save slots</button></div>
    @if($errors->any())<p class="dubai-tracking__error" role="alert">Check the slot values and try again.</p>@endif
    <div class="dubai-slots__grid">
        @foreach($slotStats as $index => $slot)
            <div class="dubai-slot-row">
                <input type="hidden" name="slots[{{ $index }}][id]" value="{{ $slot['id'] }}">
                <input class="input" name="slots[{{ $index }}][slot]" value="{{ old("slots.$index.slot", $slot['value']) }}" maxlength="32" aria-label="Slot time">
                <input class="input" type="number" name="slots[{{ $index }}][capacity]" value="{{ old("slots.$index.capacity", $slot['capacity']) }}" min="1" max="500" aria-label="Capacity for {{ $slot['value'] }}">
                <span class="dubai-slot-count">{{ $slot['booked'] }} / {{ $slot['capacity'] }} booked</span>
                <label class="dubai-slot-toggle"><input type="checkbox" name="slots[{{ $index }}][is_blocked]" value="1" @checked(old("slots.$index.is_blocked", $slot['blocked']))> Block</label>
                <label class="dubai-slot-delete"><input type="checkbox" name="slots[{{ $index }}][delete]" value="1"> Remove</label>
            </div>
        @endforeach
    </div>
    <div class="dubai-slot-new">
        <input class="input" name="new_slot" value="{{ old('new_slot') }}" maxlength="32" placeholder="New time, e.g. 4:00 - 4:30" aria-label="New slot time">
        <input class="input" type="number" name="new_capacity" value="{{ old('new_capacity', 15) }}" min="1" max="500" aria-label="New slot capacity">
        <button class="button" type="submit">Add and save</button>
    </div>
    <p class="dubai-slot-note">Removing a slot with bookings blocks it instead, preserving the people who already booked. Lowering capacity below the current booking count makes the slot full immediately.</p>
</form>

<div class="dubai-tracking">
    <form class="panel dubai-tracking__form" method="post" action="{{ route('admin.dubai-tracking.update') }}" novalidate>
        @csrf
        @method('PUT')
        <header><h2>Provider details</h2><p>Only public browser IDs are stored here. Do not enter access tokens, passwords, or a Google service-account key.</p></header>

        @php($isEnabled = old('enabled', $tracking['enabled']) === '1')
        <div class="dubai-tracking__status {{ $isEnabled ? 'is-enabled' : '' }}" aria-live="polite"><span class="dubai-tracking__status-icon" aria-hidden="true">{{ $isEnabled ? '✓' : 'Ⅱ' }}</span><div><strong>{{ $isEnabled ? 'Tracking is enabled' : 'Tracking is paused' }}</strong><span>{{ $isEnabled ? 'Visitors to /dubai now send events to the configured provider(s).' : 'No Meta or Google requests are made from the Dubai page.' }}</span></div></div>

        @if($prefilledFromExpo)
            <div class="dubai-tracking__hint" role="note">These IDs are pre-filled from <strong>Expo tracking</strong>. Review them and save to use the same accounts for Dubai.</div>
        @endif

        <div class="dubai-tracking__fields">
            <label class="dubai-tracking__switch" for="tracking-enabled"><span><strong>Enable advertising tracking</strong><span>Turn this on after at least one provider ID has been verified by the Ads Manager.</span></span><input id="tracking-enabled" type="checkbox" name="enabled" value="1" @checked($isEnabled)></label>
            @error('enabled')<small class="dubai-tracking__error" role="alert">{{ $message }}</small>@enderror

            <div class="dubai-tracking__field"><label for="meta-pixel-id">Meta Pixel ID</label><input class="input" id="meta-pixel-id" name="meta_pixel_id" value="{{ old('meta_pixel_id', $tracking['meta_pixel_id']) }}" inputmode="numeric" autocomplete="off" placeholder="123456789012345"><small>Optional. Enter the numeric Pixel ID from Meta Events Manager.</small>@error('meta_pixel_id')<small class="dubai-tracking__error" role="alert">{{ $message }}</small>@enderror</div>

            <div class="dubai-tracking__field"><label for="google-ads-id">Google Ads tag ID</label><input class="input" id="google-ads-id" name="google_ads_id" value="{{ old('google_ads_id', $tracking['google_ads_id']) }}" autocapitalize="characters" autocomplete="off" placeholder="AW-123456789"><small>Optional. Use the Google tag ID shown in Google Ads, beginning with <strong>AW-</strong>.</small>@error('google_ads_id')<small class="dubai-tracking__error" role="alert">{{ $message }}</small>@enderror</div>

            <div class="dubai-tracking__field"><label for="google-ads-conversion-label">Google Ads conversion label</label><input class="input" id="google-ads-conversion-label" name="google_ads_conversion_label" value="{{ old('google_ads_conversion_label', $tracking['google_ads_conversion_label']) }}" autocomplete="off" placeholder="Optional conversion label"><small>Optional. With a label, a saved enquiry is reported as a Google Ads conversion. Without one, it is reported as a <strong>generate_lead</strong> event.</small>@error('google_ads_conversion_label')<small class="dubai-tracking__error" role="alert">{{ $message }}</small>@enderror</div>
        </div>

        <footer class="dubai-tracking__actions"><small>Saving applies to the <strong>Study in Dubai</strong> page only: <code>/dubai</code>.</small><button class="button" type="submit">Save tracking setup</button></footer>
    </form>

    <aside class="panel dubai-tracking__info">
        <div><span class="eyebrow">What this sends</span><h2>Simple event flow</h2></div>
        <div class="dubai-tracking__step"><span>1</span><div><strong>Page view</strong><p>Sent when a visitor opens /dubai after tracking is enabled.</p></div></div>
        <div class="dubai-tracking__step"><span>2</span><div><strong>Contact</strong><p>Sent when a visitor taps WhatsApp or the call button.</p></div></div>
        <div class="dubai-tracking__step"><span>3</span><div><strong>Confirmed lead</strong><p>Sent only after the enquiry has been saved to the GEIC dashboard and CRM.</p></div></div>
        <p>Enquiries are saved with destination <strong>Dubai</strong> and any UTM campaign values, so they also appear in Student enquiries and the CRM.</p>
        <div class="dubai-tracking__links">
            @can('content.manage')<a class="button" href="{{ route('admin.pages.edit', 'dubai') }}">Edit page content</a>@endcan
            <a class="button" href="{{ $publicUrl }}" target="_blank" rel="noopener">View live page</a>
        </div>
    </aside>
</div>

@if($canViewLeads)
    <section class="panel dubai-leads" id="dubai-leads" aria-labelledby="dubai-leads-title">
        <div class="dubai-leads__head">
            <h2 id="dubai-leads-title">Dubai enquiries</h2>
            <div class="dubai-leads__meta"><span>{{ number_format($leads->total()) }} {{ $leads->total() === 1 ? 'lead' : 'leads' }} found</span>@can('enquiries.export')<a class="button dubai-export" href="{{ route('admin.dubai-tracking.export', array_filter($filters, fn ($value) => $value !== '' && $value !== 'all')) }}" @if($leads->total() === 0) aria-disabled="true" tabindex="-1" @endif><svg viewBox="0 0 24 24" aria-hidden="true"><path d="M12 3v12M8 11l4 4 4-4M5 20h14"/></svg>Export CSV</a>@endcan</div>
        </div>
        <form class="dubai-filters" method="get" action="{{ route('admin.dubai-tracking.edit') }}#dubai-leads" role="search">
            <input class="input" type="search" name="q" value="{{ $filters['q'] }}" placeholder="Search name, email, phone or city" aria-label="Search leads">
            <select class="input" name="level" aria-label="Study level"><option value="">All study levels</option>@foreach($filterOptions['levels'] as $option)<option value="{{ $option }}" @selected($filters['level'] === $option)>{{ $option }}</option>@endforeach</select>
            <select class="input" name="intake" aria-label="Intake"><option value="">All intakes</option>@foreach($filterOptions['intakes'] as $option)<option value="{{ $option }}" @selected($filters['intake'] === $option)>{{ $option }}</option>@endforeach</select>
            <select class="input" name="slot" aria-label="Counselling slot"><option value="">All counselling slots</option>@foreach($filterOptions['slots'] as $option)<option value="{{ $option }}" @selected($filters['slot'] === $option)>{{ $option }}</option>@endforeach</select>
            <select class="input" name="budget" aria-label="Study budget"><option value="">All budgets</option>@foreach($filterOptions['budgets'] as $option)<option value="{{ $option }}" @selected($filters['budget'] === $option)>{{ \Illuminate\Support\Str::before($option, ' – ') }}</option>@endforeach</select>
            <select class="input" name="source" aria-label="Campaign source"><option value="">All sources</option><option value="direct" @selected($filters['source'] === 'direct')>Direct (no campaign)</option>@foreach($filterOptions['sources'] as $option)<option value="{{ $option }}" @selected($filters['source'] === $option)>{{ $option }}</option>@endforeach</select>
            <select class="input" name="dup" aria-label="Duplicates">@foreach($filterOptions['duplicates'] as $value => $label)<option value="{{ $value }}" @selected($filters['dup'] === (string) $value)>{{ $label }}</option>@endforeach</select>
            <select class="input" name="period" aria-label="Date range">@foreach($filterOptions['periods'] as $value => $label)<option value="{{ $value }}" @selected($filters['period'] === (string) $value)>{{ $label }}</option>@endforeach</select>
            <div class="dubai-filters__actions"><button class="button" type="submit">Filter</button><a class="dubai-filters__reset" href="{{ route('admin.dubai-tracking.edit') }}#dubai-leads">Reset</a></div>
        </form>
        @if($leads->isEmpty())
            <p class="dubai-leads__empty">No Dubai enquiries match these filters.</p>
        @else
            <table>
                <thead><tr><th>Student</th><th>Study plan</th><th>Campaign</th><th>Received</th></tr></thead>
                <tbody>
                    @foreach($leads as $lead)
                        @php($budget = str_starts_with((string) $lead->message, 'Approx. yearly budget: ') ? \Illuminate\Support\Str::before(\Illuminate\Support\Str::after(strtok((string) $lead->message, "\n"), 'Approx. yearly budget: '), ' – ') : null)
                        <tr>
                            <td>{{ $lead->full_name }}@if(($repeatCounts[$lead->id] ?? 1) > 1)<span class="dubai-repeat" title="Same email or phone submitted {{ $repeatCounts[$lead->id] }} times">Repeat ×{{ $repeatCounts[$lead->id] }}</span>@endif<small>{{ $lead->email }} · {{ $lead->phone }}</small></td>
                            <td>{{ $lead->study_level }}<small>{{ $lead->preferred_intake }} · {{ $lead->city }}</small>@if($lead->preferred_time_slot)<small>Counselling: {{ $lead->preferred_time_slot }}</small>@endif @if($budget)<small>Budget: {{ $budget }}</small>@endif</td>
                            <td>{{ $lead->utm_source ?: 'Direct' }}<small>{{ $lead->utm_campaign ?: '—' }}</small></td>
                            <td>{{ \Illuminate\Support\Carbon::parse($lead->created_at)->format('d M Y') }}<small>{{ \Illuminate\Support\Carbon::parse($lead->created_at)->format('h:i A') }}</small></td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
            @if($leads->hasPages())
                <nav class="dubai-pagination" aria-label="Lead pages">@if($leads->onFirstPage())<span aria-disabled="true">‹</span>@else<a href="{{ $leads->previousPageUrl() }}#dubai-leads" aria-label="Previous page">‹</a>@endif @foreach($leads->getUrlRange(max(1, $leads->currentPage() - 2), min($leads->lastPage(), $leads->currentPage() + 2)) as $pageNumber => $url)<a class="{{ $pageNumber === $leads->currentPage() ? 'active' : '' }}" href="{{ $url }}#dubai-leads" @if($pageNumber === $leads->currentPage()) aria-current="page" @endif>{{ $pageNumber }}</a>@endforeach @if($leads->hasMorePages())<a href="{{ $leads->nextPageUrl() }}#dubai-leads" aria-label="Next page">›</a>@else<span aria-disabled="true">›</span>@endif</nav>
            @endif
        @endif
    </section>
@endif
@endsection
