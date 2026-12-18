<h1>Welcome, {!! Auth::user()->displayName !!}!</h1>

@include('widgets._event_banner')

@php
    $dashboardShortcuts = \App\Models\EventBanner::dashboardShortcuts();
@endphp
<div class="row">
    @if ($dashboardShortcuts->count())
        <div class="col-lg-8 mb-4 si-news-col">
            @include('widgets._news', ['textPreview' => true])
        </div>
        <div class="col-lg-4 mb-4">
            @include('widgets._dashboard_shortcuts', ['shortcuts' => $dashboardShortcuts])
        </div>
    @else
        {{-- no shortcuts on: news takes the whole row (its card has its own mb-4) --}}
        <div class="col-12">
            @include('widgets._news', ['textPreview' => true])
        </div>
    @endif
</div>

@include('widgets._sales')


{{-- <div class="row justify-content-center">
    <div class="col-md-6">
        <div class="card mb-4">
            <div class="card-body text-center">
                <img loading="lazy" src="{{ asset('images/account.png') }}" alt="Account" />
                <h5 class="card-title">Account</h5>
            </div>
            <ul class="list-group list-group-flush">
                <li class="list-group-item"><a href="{{ Auth::user()->url }}">Profile</a></li>
                <li class="list-group-item"><a href="{{ url('account/settings') }}">User Settings</a></li>
                <li class="list-group-item"><a href="{{ url('trades/open') }}">Trades</a></li>
            </ul>
        </div>
    </div>
    <div class="col-md-6">
        <div class="card mb-4">
            <div class="card-body text-center">
                <img loading="lazy" src="{{ asset('images/characters.png') }}" alt="Characters" />
                <h5 class="card-title">Characters</h5>
            </div>
            <ul class="list-group list-group-flush">
                <li class="list-group-item"><a href="{{ url('characters') }}">My Characters</a></li>
                <li class="list-group-item"><a href="{{ url('characters/myos') }}">My MYO Slots</a></li>
                <li class="list-group-item"><a href="{{ url('characters/transfers/incoming') }}">Character Transfers</a></li>
            </ul>
        </div>
    </div>
    <div class="col-md-6">
        <div class="card mb-4">
            <div class="card-body text-center">
                <img loading="lazy" src="{{ asset('images/inventory.png') }}" alt="Inventory" />
                <h5 class="card-title">Inventory</h5>
            </div>
            <ul class="list-group list-group-flush">
                <li class="list-group-item"><a href="{{ url('inventory') }}">My Inventory</a></li>
                <li class="list-group-item"><a href="{{ Auth::user()->url . '/item-logs' }}">Item Logs</a></li>
            </ul>
        </div>
    </div>
    <div class="col-md-6">
        <div class="card">
            <div class="card-body text-center">
                <img loading="lazy" src="{{ asset('images/currency.png') }}" alt="Bank" />
                <h5 class="card-title">Bank</h5>
            </div>
            <ul class="list-group list-group-flush">
                <li class="list-group-item"><a href="{{ url('bank') }}">Bank</a></li>
                <li class="list-group-item"><a href="{{ Auth::user()->url . '/currency-logs' }}">Currency Logs</a></li>
            </ul>
        </div>
    </div>
    <div class="col-md-6">
        <div class="card mb-12">
            <div class="card-body text-center">
                <img alt="" loading="lazy" src="{{ asset('images/awards.png') }}" />
                <h5 class="card-title">{{ ucfirst(__('awards.awards')) }}</h5>
            </div>
            <ul class="list-group list-group-flush">
                <li class="list-group-item"><a href="{{ url(__('awards.awardcase')) }}">My {{ ucfirst(__('awards.awards')) }}</a></li>
                <li class="list-group-item"><a href="{{ Auth::user()->url . '/' . __('awards.award') . '-logs' }}">{{ ucfirst(__('awards.award')) }} Logs</a></li>
            </ul>
        </div>
    </div>
</div> --}}

@include('widgets._recent_gallery_submissions', ['gallerySubmissions' => $gallerySubmissions])
