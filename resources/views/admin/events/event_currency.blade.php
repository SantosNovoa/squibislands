@extends('admin.layout')

@section('admin-title')
    Event Settings
@endsection

@section('admin-content')
    {!! breadcrumbs(['Admin Panel' => 'admin', 'Event Settings' => 'admin/event-settings']) !!}

    <h1>
        Event Settings
        @if ($currency)
            <a href="#" class="btn btn-outline-danger float-right clear-currency-button">Clear Event Currency</a>
        @endif
    </h1>

    <p>This page displays information about the current event currency and any global tracking. You may also clear all users' event score here.</p>
    <p class="text-muted">The event currency, global score, goal, teams and weighting are set on the <a href="{{ url('admin/settings') }}">Site Settings</a> page (<code>event_*</code> settings).</p>

    @if ($currency)
        <p>The current event currency is {{ $currency->name }}.</p>

        <h3>Global Event Score</h3>
        @if (Settings::get('event_global_score'))
            <p>There <strong>is</strong> currently global tracking of event score. The current total is {!! $currency->display($total ? $total->quantity : 0) !!}.</p>

            <p>
                Users can view information about the current global score here:

                {!! Form::text('url', url('event-tracking'), ['class' => 'form-control mb-4', 'disabled']) !!}

                This page includes information from a text page.
                @if ($page && Auth::user()->hasPower('edit_pages'))
                    You can edit this page <a href="{{ url('/admin/pages/edit/' . $page->id) }}">here</a>.
                @elseif (!$page)
                    <span class="text-danger">The "event-tracker" text page doesn't exist yet. Run <code>php artisan add-text-pages</code> to create it.</span>
                @endif
            </p>

            @if (Settings::get('event_global_goal') != 0)
                <h4>Goal</h4>

                <p>The current goal is set to {!! $currency->display(Settings::get('event_global_goal')) !!}. Note that no action is taken automatically as a result of user progress, so any rewards, etc. will need to be distributed through other means.</p>

                <div class="progress mb-2" style="height: 2em;">
                    <div class="progress-bar bg-success" role="progressbar" style="width: {{ $progress }}%" aria-valuenow="{{ $progress }}" aria-valuemin="0" aria-valuemax="100">
                        @if ($total && $total->quantity > 0)
                            <h5 class="align-self-center my-2">{{ $total->quantity }}/{{ Settings::get('event_global_goal') }}</h5>
                        @endif
                    </div>
                </div>
            @else
                <p>There is no goal set.</p>
            @endif
        @else
            <p>There <strong>is not</strong> currently global tracking of event score.</p>
        @endif
    @else
        <p class="text-danger">The currency set as the event currency (ID {{ Settings::get('event_currency') }}) does not exist. Set <code>event_currency</code> on the Site Settings page.</p>
    @endif

    <h2 class="mt-4">Team Settings</h2>

    <p>Teams are currently <strong>{{ Settings::get('event_teams') ? 'enabled' : 'disabled' }}</strong>.</p>

    <p>
        Here you can set teams that users may join as part of an event. Note that teams <strong>must be enabled</strong> for this to have any effect, but you may still adjust these settings, e.g. to perform setup, with the setting disabled. Teams can optionally have a logo image.<br />
        Much like with event score, a team's score will increase when one of its members gains event currency (by the amount of currency gained). Additionally, once a team is created, its raw score can be adjusted. If weighting is enabled, the weighted score will also be displayed.
    </p>

    <p>
        Note that teams <strong>may not be removed</strong> while teams are enabled, as a safety precaution while an event is running.
        While teams are enabled, users who haven't joined a team <strong>can't receive the event currency</strong>.
    </p>

    {!! Form::open(['url' => 'admin/event-settings/teams', 'files' => true]) !!}
    <div class="text-right mb-3"><a href="#" class="btn btn-primary" id="add-team">Add Team</a></div>
    <div id="teamList">
        @foreach ($teams as $team)
            <div class="input-group mb-2">
                @if ($team->has_image)
                    <div class="input-group-prepend">
                        <span class="input-group-text"><a href="{{ $team->imageUrl }}" data-lightbox="entry" data-toggle="tooltip" title="Click to see full image"><img src="{{ $team->imageUrl }}" class="mw-100 mh-100" style="height:20px;" alt="{{ $team->name }}" /></a></span>
                        <div class="input-group-text">
                            {!! Form::checkbox('remove_image[' . $team->id . ']', 1, 0, ['data-toggle' => 'tooltip', 'title' => 'Remove Image', 'aria-label' => 'Remove Image']) !!}
                        </div>
                    </div>
                @endif
                {!! Form::text('name[' . $team->id . ']', $team->name, ['class' => 'form-control', 'placeholder' => 'Team Name', 'aria-label' => 'Team Name']) !!}
                {!! Form::number('score[' . $team->id . ']', $team->score, ['class' => 'form-control', 'placeholder' => 'Team Score (Raw)', 'aria-label' => 'Team Score (Raw)']) !!}
                @if (Settings::get('event_weighting'))
                    {!! Form::text('weighted[' . $team->id . ']', $team->weightedScore, ['class' => 'form-control', 'placeholder' => 'Team Score (Weighted)', 'aria-label' => 'Team Score (Weighted)', 'disabled']) !!}
                @endif
                <div class="custom-file">
                    {!! Form::file('image[' . $team->id . ']', ['class' => 'custom-file-input', 'id' => 'team-' . $team->id]) !!}
                    {!! Form::label('team-' . $team->id, 'Team Logo (Optional)', ['class' => 'custom-file-label']) !!}
                </div>
                <div class="input-group-append">
                    <a href="#" class="remove-team btn btn-danger" aria-label="Remove Team">×</a>
                </div>
            </div>
        @endforeach
    </div>

    <div class="text-right">
        {!! Form::submit('Submit', ['class' => 'btn btn-primary']) !!}
    </div>
    {!! Form::close() !!}

    @if ($teams->count())
        <h2 class="mt-4">Team Members</h2>

        <p>
            Add users to a team or remove them from one. Removing a user takes them off their team and resets their contribution.
            Check <strong>Deduct score</strong> to also subtract what they contributed from the team's score (e.g. for test accounts).
            A user who is already on a team has to be removed before they can be added to a different one.
        </p>

        {!! Form::open(['url' => 'admin/event-settings/teams/members/add']) !!}
        <div class="row">
            <div class="col-md-5 form-group">
                {!! Form::label('member_user_id', 'User') !!}
                {!! Form::select('user_id', $users, null, ['class' => 'form-control', 'id' => 'member_user_id', 'placeholder' => 'Select a user']) !!}
            </div>
            <div class="col-md-5 form-group">
                {!! Form::label('member_team_id', 'Team') !!}
                {!! Form::select('team_id', $teams->pluck('name', 'id')->toArray(), null, ['class' => 'form-control', 'id' => 'member_team_id', 'placeholder' => 'Select a team']) !!}
            </div>
            <div class="col-md-2 form-group d-flex align-items-end">
                {!! Form::submit('Add to Team', ['class' => 'btn btn-primary w-100']) !!}
            </div>
        </div>
        {!! Form::close() !!}

        @foreach ($teams as $team)
            @php
                $teamMembers = $team->members->filter(fn ($member) => $member->user)->sortBy(fn ($member) => strtolower($member->user->name));
            @endphp
            <h4 class="mt-4">{{ $team->name }} <small class="text-muted">({{ $teamMembers->count() }} {{ $teamMembers->count() == 1 ? 'member' : 'members' }})</small></h4>
            @if ($teamMembers->count())
                <div class="table-responsive">
                    <table class="table table-striped table-sm">
                        <thead>
                            <tr>
                                <th>Username</th>
                                <th>Contributed</th>
                                <th class="text-right">Remove</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($teamMembers as $member)
                                <tr>
                                    <td class="align-middle">
                                        {!! $member->user->displayName !!}
                                    </td>
                                    <td class="align-middle">
                                        {!! $currency ? $currency->display($member->event_score) : $member->event_score !!}
                                    </td>
                                    <td class="text-right">
                                        {!! Form::open(['url' => 'admin/event-settings/teams/members/remove/' . $member->user_id, 'class' => 'd-inline-flex align-items-center justify-content-end remove-member-form', 'data-name' => $member->user->name]) !!}
                                        <div class="form-check mr-2 mb-0">
                                            {!! Form::checkbox('deduct_score', 1, false, ['class' => 'form-check-input', 'id' => 'deduct-' . $member->user_id]) !!}
                                            {!! Form::label('deduct-' . $member->user_id, 'Deduct score', ['class' => 'form-check-label small']) !!}
                                        </div>
                                        {!! Form::submit('Remove', ['class' => 'btn btn-sm btn-danger']) !!}
                                        {!! Form::close() !!}
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            @else
                <p class="text-muted">No members yet.</p>
            @endif
        @endforeach
    @endif

    {{-- Template for new team rows; inputs are renamed with a unique "new-N" key when cloned so they can't collide with existing team IDs. --}}
    <div class="team-row hide input-group mb-2">
        <input type="text" data-field="name" class="form-control" placeholder="Team Name" aria-label="Team Name">
        <div class="custom-file">
            <input type="file" data-field="image" class="custom-file-input">
            <label class="custom-file-label">Team Logo (Optional)</label>
        </div>
        <div class="input-group-append">
            <a href="#" class="remove-team btn btn-danger" aria-label="Remove Team">×</a>
        </div>
    </div>
@endsection

@section('scripts')
    @parent
    <script>
        $(document).ready(function() {
            var newTeamCount = 0;

            $('.clear-currency-button').on('click', function(e) {
                e.preventDefault();
                loadModal("{{ url('admin/event-settings/clear') }}", 'Clear Event Currency');
            });

            $('#member_user_id').selectize();

            $('.remove-member-form').on('submit', function(e) {
                var name = $(this).data('name');
                var deduct = $(this).find('input[name=deduct_score]').is(':checked');
                if (!confirm('Remove ' + name + ' from their team?' + (deduct ? ' Their contribution will also be deducted from the team score.' : ''))) {
                    e.preventDefault();
                }
            });

            $('#add-team').on('click', function(e) {
                e.preventDefault();
                addTeamRow();
            });
            $('#teamList .remove-team').on('click', function(e) {
                e.preventDefault();
                removeTeamRow($(this));
            });

            function addTeamRow() {
                var key = 'new-' + (++newTeamCount);
                var $clone = $('.team-row').first().clone();
                $clone.find('[data-field=name]').attr('name', 'name[' + key + ']');
                $clone.find('[data-field=image]').attr({ name: 'image[' + key + ']', id: 'team-' + key });
                $clone.find('.custom-file-label').attr('for', 'team-' + key);
                $('#teamList').append($clone);
                $clone.removeClass('hide team-row');
                $clone.addClass('d-flex');
                $clone.find('.remove-team').on('click', function(e) {
                    e.preventDefault();
                    removeTeamRow($(this));
                });
                if (window.bsCustomFileInput) bsCustomFileInput.init();
            }

            function removeTeamRow($trigger) {
                $trigger.closest('.input-group').remove();
            }
        });
    </script>
@endsection
