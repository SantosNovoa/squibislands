@extends('layouts.app')

@section('title')
    Event Tracking
@endsection

@section('content')
    {!! breadcrumbs(['Event Tracking' => 'event-tracking']) !!}
    <h1>Event Tracking</h1>

    @if ($page)
        <div class="site-page-content parsed-text">
            {!! $page->parsed_text !!}
        </div>
    @endif

    @if ($currency)
        @if (Settings::get('event_global_score') && Settings::get('event_global_goal') != 0)
            <div class="progress mb-2" style="height: 2em;">
                <div class="progress-bar bg-success" role="progressbar" style="width: {{ $progress }}%" aria-valuenow="{{ $progress }}" aria-valuemin="0" aria-valuemax="100">
                    @if ($total && $total->quantity > 0)
                        <h5 class="align-self-center my-2">{{ $total->quantity }}/{{ Settings::get('event_global_goal') }}</h5>
                    @endif
                </div>
            </div>
        @endif
        @if (Settings::get('event_teams') && $teams->count())
            @php
                $teamColours = ['bg-success', 'bg-danger', 'bg-info', 'bg-warning', 'bg-primary', 'bg-secondary'];
                $teamTotal = $teams->sum(fn ($team) => $team->weightedScore);
            @endphp
            <div class="progress mb-2" style="height: 2em;">
                @foreach ($teams as $team)
                    @php
                        $teamShare = $teamTotal > 0 ? ($team->weightedScore / $teamTotal) * 100 : 100 / $teams->count();
                    @endphp
                    <div class="progress-bar progress-bar-striped progress-bar-animated {{ $teamColours[$loop->index % count($teamColours)] }}" role="progressbar" style="width: {{ $teamShare }}%" aria-valuenow="{{ round($teamShare) }}" aria-valuemin="0" aria-valuemax="100" data-toggle="tooltip" title="{{ $team->name }}: {{ $team->weightedScore }}">
                        @if ($teamShare > 0)
                            <h5 class="align-self-center my-2">{{ $team->name }} ・ {{ round($teamShare) }}%</h5>
                        @endif
                    </div>
                @endforeach
            </div>
        @endif
        @if (Settings::get('event_global_score'))
            <p class="text-center">
                The current event currency is {{ $currency->name }}, and the current global total is {!! $currency->display($total ? $total->quantity : 0) !!}{{ Settings::get('event_global_goal') != 0 ? '.' : '!' }}
                @if (Settings::get('event_global_goal') != 0)
                    The current overall goal is {!! $currency->display(Settings::get('event_global_goal')) !!}!
                @endif
            </p>
        @endif

        @if (Settings::get('event_teams'))
            @if ($teams->count())
                @if (Auth::check() && !isset(Auth::user()->settings->team_id))
                    <p class="text-center">
                        It seems you haven't selected a team yet! You can choose one of the teams here-- but choose carefully, as your decision is final!
                    </p>
                @endif

                @if (Settings::get('event_weighting'))
                    <p class="text-center">
                        Note that the team scores displayed here are <strong>weighted</strong> based on the number of members each team has!
                    </p>
                @endif

                <div class="row">
                    @foreach ($teams as $team)
                        {!! $loop->remaining + 1 == $loop->count % 3 ? '<div class="my-auto col mobile-hide"></div>' : '' !!}
                        <div class="col-md-4 mb-3 text-center">
                            @if ($team->has_image)
                                <img loading="lazy" src="{{ $team->imageUrl }}" class="d-block mx-auto mb-2" alt="{{ $team->name }}" style="width: 300px; max-width: 100%; height: auto; aspect-ratio: 1 / 1; object-fit: contain;" />
                            @endif
                            <h3>{{ $team->name }}</h3>
                            <p>
                                Members: {{ $team->members->count() }} ・
                                Score: {{ $team->weightedScore }}
                            </p>
                            @php
                                $teamMembers = $team->members->filter(fn ($member) => $member->user)->sortBy(fn ($member) => strtolower($member->user->name))->sortByDesc('event_score');
                            @endphp
                            @if ($teamMembers->count())
                                <a class="btn btn-sm btn-outline-secondary mb-2" data-toggle="collapse" href="#team-members-{{ $team->id }}" role="button" aria-expanded="false" aria-controls="team-members-{{ $team->id }}">
                                    <i class="fas fa-users mr-1"></i> View Members
                                </a>
                                <div class="collapse" id="team-members-{{ $team->id }}">
                                    <div class="table-responsive mb-2 text-left" style="max-height: 300px; overflow-y: auto;">
                                        <table class="table table-striped table-sm mb-0">
                                            <thead>
                                                <tr>
                                                    <th>Username</th>
                                                    <th>Contributed</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                @foreach ($teamMembers as $member)
                                                    <tr>
                                                        <td>
                                                            {!! $member->user->displayName !!}
                                                        </td>
                                                        <td>
                                                            {!! $currency->display($member->event_score) !!}
                                                        </td>
                                                    </tr>
                                                @endforeach
                                            </tbody>
                                        </table>
                                    </div>
                                </div>
                            @endif
                            @if (Auth::check() && !isset(Auth::user()->settings->team_id))
                                {!! Form::open(['url' => 'event-tracking/team/' . $team->id]) !!}
                                {!! Form::submit('Join Team', ['class' => 'btn btn-primary']) !!}
                                {!! Form::close() !!}
                            @elseif (Auth::check() && Auth::user()->settings->team_id == $team->id)
                                <p><strong>This is your team!</strong></p>
                            @endif
                        </div>
                        {!! $loop->count % 3 != 0 && $loop->last ? '<div class="my-auto col mobile-hide"></div>' : '' !!}
                        {!! $loop->iteration % 3 == 0 ? '<div class="w-100"></div>' : '' !!}
                    @endforeach
                </div>
            @else
                <p class="text-center">No teams have been set up yet.</p>
            @endif
        @endif
    @else
        <p>Oh no! It seems there's no event currency.</p>
    @endif
@endsection
