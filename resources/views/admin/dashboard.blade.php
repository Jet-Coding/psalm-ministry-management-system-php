@extends('layouts.admin')

@section('title', 'Dashboard')

@section('content')
@php
    $stats = $stats ?? [];

    $format = fn ($value) => number_format((float) ($value ?? 0));

    // The DashboardController may provide these collections. Empty collections
    // keep the page safe while the corresponding live queries are being added.
    $campusSummary = collect($campusSummary ?? $campusTargetSummary ?? []);
    $recentEvangelism = collect($recentEvangelism ?? []);
    $recentCclSessions = collect($recentCclSessions ?? []);
    $recentActivities = collect($recentActivities ?? []);

    $campusNames = [
        'Siquijor State College',
        'Carmel College',
        'Larena National Vocational School',
        'San Juan National High School',
        'Maria National High School',
        'Enrique Villanueva National High School',
        'Lazi National Agricultural School',
    ];

    $selectedYear = request('year', now('Asia/Manila')->year);
    $selectedMonth = request('month', now('Asia/Manila')->month);

    $primaryCards = [
        [
            'label' => 'Evangelistic Contacts',
            'value' => $stats['total_evangelistic_contacts'] ?? 0,
            'note' => 'Individuals reached with the Gospel',
            'icon' => 'fa-bullhorn',
        ],
        [
            'label' => 'Spiritual Interest',
            'value' => $stats['total_spiritual_interest'] ?? 0,
            'note' => 'Individuals who expressed spiritual interest',
            'icon' => 'fa-heart',
        ],
        [
            'label' => 'Total Disciples',
            'value' => $stats['total_enrolled'] ?? 0,
            'note' => 'Registered disciples in the ministry',
            'icon' => 'fa-people-group',
        ],
    ];

    $milestoneCards = [
        ['label' => 'CCL Enrolled', 'lesson' => 'L1', 'description' => 'Approved completion of Lesson 1', 'value' => $stats['total_enrolled'] ?? 0],
        ['label' => 'CCL Decision', 'lesson' => 'L5', 'description' => 'Approved completion of Lesson 5', 'value' => $stats['total_decisions'] ?? 0],
        ['label' => 'CCL Graduates', 'lesson' => 'L10', 'description' => 'Approved completion of all 10 lessons', 'value' => $stats['total_graduates'] ?? 0],
    ];

    $targetCards = [
        ['label' => 'Evangelistic Contacts', 'actual' => 'actual_evangelistic_contacts', 'target' => 'target_evangelistic_contacts', 'progress' => 'evangelism_target_progress'],
        ['label' => 'Spiritual Interest', 'actual' => 'actual_spiritual_interest', 'target' => 'target_spiritual_interest', 'progress' => 'spiritual_interest_target_progress'],
        ['label' => 'CCL Enrolled', 'actual' => 'actual_enrolled', 'target' => 'target_enrolled', 'progress' => 'enrolled_target_progress'],
        ['label' => 'CCL Decision', 'actual' => 'actual_decisions', 'target' => 'target_decisions', 'progress' => 'decision_target_progress'],
        ['label' => 'CCL Graduates', 'actual' => 'actual_graduates', 'target' => 'target_graduates', 'progress' => 'graduates_target_progress'],
    ];

    $monthlyRows = collect($monthlyAccomplishments ?? []);
@endphp

<style>
    .psalm-dashboard { color:#181d17; font-family:"PT Sans",Arial,sans-serif; }
    .psalm-dashboard * { box-sizing:border-box; }
    .psalm-dashboard .pd-panel { background:#fff; border:1px solid #c3c8bf; border-radius:12px; }
    .psalm-dashboard .pd-muted { color:#596158; }
    .psalm-dashboard .pd-eyebrow { color:#15803d; font-size:12px; font-weight:700; letter-spacing:.08em; text-transform:uppercase; }
    .psalm-dashboard .pd-title { color:#181d17; font-family:Archivo,Arial,sans-serif; font-weight:700; letter-spacing:-.02em; }
    .psalm-dashboard .pd-section-title { color:#181d17; font-family:Archivo,Arial,sans-serif; font-size:18px; font-weight:700; }
    .psalm-dashboard .pd-label { color:#596158; font-size:12px; font-weight:700; letter-spacing:.04em; text-transform:uppercase; }
    .psalm-dashboard .pd-number { color:#181d17; font-family:Archivo,Arial,sans-serif; font-size:30px; font-weight:700; line-height:1.1; font-variant-numeric:tabular-nums; }
    .psalm-dashboard .pd-icon { display:inline-flex; width:38px; height:38px; align-items:center; justify-content:center; border-radius:10px; background:#dcfce7; color:#15803d; }
    .psalm-dashboard .pd-chip { display:inline-flex; align-items:center; gap:6px; border-radius:999px; padding:4px 10px; background:#dcfce7; color:#14532d; font-size:11px; font-weight:700; }
    .psalm-dashboard .pd-filter { width:100%; border:1px solid #c3c8bf; border-radius:8px; background:#fff; color:#181d17; padding:9px 11px; font-size:14px; }
    .psalm-dashboard .pd-filter:focus { outline:2px solid #16a34a; outline-offset:1px; }
    .psalm-dashboard .pd-btn { display:inline-flex; align-items:center; justify-content:center; gap:8px; border-radius:8px; padding:10px 15px; font-size:13px; font-weight:700; }
    .psalm-dashboard .pd-btn-primary { background:#15803d; color:#fff; }
    .psalm-dashboard .pd-btn-primary:hover { background:#006c49; }
    .psalm-dashboard .pd-btn-secondary { border:1px solid #c3c8bf; background:#fff; color:#181d17; }
    .psalm-dashboard .pd-progress { height:9px; overflow:hidden; border-radius:99px; background:#edf2e9; }
    .psalm-dashboard .pd-progress > span { display:block; height:100%; border-radius:99px; background:#16a34a; }
    .psalm-dashboard .pd-table { width:100%; border-collapse:collapse; font-size:13px; }
    .psalm-dashboard .pd-table th { background:#f6fff2; color:#596158; font-size:11px; font-weight:700; letter-spacing:.05em; text-transform:uppercase; text-align:left; }
    .psalm-dashboard .pd-table th,.psalm-dashboard .pd-table td { padding:12px 15px; border-bottom:1px solid #e5e9e2; white-space:nowrap; }
    .psalm-dashboard .pd-table tr:last-child td { border-bottom:0; }
    .psalm-dashboard .pd-table .pd-right { text-align:right; }
    .psalm-dashboard .pd-scroll { overflow-x:auto; }
    .psalm-dashboard .pd-stat-grid { display:grid; grid-template-columns:repeat(3,minmax(0,1fr)); gap:16px; }
    .psalm-dashboard .pd-milestone-grid { display:grid; grid-template-columns:repeat(3,minmax(0,1fr)); gap:16px; }
    .psalm-dashboard .pd-overview-grid { display:grid; grid-template-columns:minmax(0,1.65fr) minmax(300px,1fr); gap:20px; }
    .psalm-dashboard .pd-bottom-grid { display:grid; grid-template-columns:minmax(0,1.3fr) minmax(300px,1fr); gap:20px; }
    .psalm-dashboard .pd-filter-grid { display:grid; grid-template-columns:repeat(5,minmax(0,1fr)) auto; gap:12px; align-items:end; }
    .psalm-dashboard .pd-funnel-row { display:grid; grid-template-columns:1fr auto; gap:12px; align-items:center; padding:10px 0; border-bottom:1px solid #e5e9e2; }
    .psalm-dashboard .pd-funnel-row:last-child { border-bottom:0; }
    .psalm-dashboard .pd-activity { display:flex; gap:12px; padding:13px 0; border-bottom:1px solid #e5e9e2; }
    .psalm-dashboard .pd-activity:last-child { border-bottom:0; }
    .psalm-dashboard .pd-chart-bars { display:flex; height:190px; align-items:end; justify-content:space-around; gap:12px; border-bottom:1px solid #c3c8bf; padding:10px 8px 0; }
    .psalm-dashboard .pd-chart-col { display:flex; height:100%; flex:1; flex-direction:column; align-items:center; justify-content:end; gap:7px; }
    .psalm-dashboard .pd-chart-bar { width:min(34px,75%); min-height:3px; border-radius:6px 6px 0 0; background:#16a34a; }
    .psalm-dashboard .pd-chart-label { color:#737971; font-size:11px; }
    @media(max-width:1100px) {
        .psalm-dashboard .pd-filter-grid { grid-template-columns:repeat(3,minmax(0,1fr)); }
        .psalm-dashboard .pd-overview-grid,.psalm-dashboard .pd-bottom-grid { grid-template-columns:1fr; }
    }
    @media(max-width:700px) {
        .psalm-dashboard .pd-stat-grid,.psalm-dashboard .pd-milestone-grid { grid-template-columns:1fr; }
        .psalm-dashboard .pd-filter-grid { grid-template-columns:1fr 1fr; }
        .psalm-dashboard .pd-number { font-size:27px; }
    }
</style>

<div class="psalm-dashboard space-y-6">
    {{-- Page heading --}}
    <header class="flex flex-col md:flex-row md:items-center md:justify-between gap-4">
        <div>
            <p class="pd-eyebrow mb-1">Siquijor District • Ministry Overview</p>
            <div class="flex flex-wrap items-center gap-3">
                <h2 class="pd-title text-2xl md:text-3xl">Ministry Dashboard</h2>
                <span class="pd-chip"><span class="h-2 w-2 rounded-full bg-emerald-500"></span> Asia/Manila • Cutoff 5th</span>
            </div>
            <p class="pd-muted mt-2 text-sm">Centralized evangelism, discipleship, and Caring Circle Lesson accomplishments.</p>
        </div>
        <div class="flex flex-wrap gap-2">
            <span class="pd-muted self-center text-sm"><i class="fa-regular fa-calendar mr-2 text-green-700"></i>{{ now('Asia/Manila')->format('F d, Y') }}</span>
            @if(\Illuminate\Support\Facades\Route::has('admin.evangelism.create'))
                <a href="{{ route('admin.evangelism.create') }}" class="pd-btn pd-btn-primary"><i class="fa-solid fa-plus"></i> Record Contact</a>
            @endif
        </div>
    </header>

    {{-- Dashboard filters --}}
    <section class="pd-panel p-4 md:p-5">
        <div class="flex items-center justify-between mb-4">
            <h3 class="font-bold text-base">Dashboard Filters</h3>
            <span class="pd-muted text-xs">Choose a reporting period and coverage</span>
        </div>
        <form method="GET" action="{{ route('dashboard') }}" class="pd-filter-grid">
            <label class="block">
                <span class="pd-label block mb-2">School Year</span>
                <select name="year" class="pd-filter">
                    <option value="">All Years</option>
                    @foreach(($years ?? []) as $year)
                        <option value="{{ $year }}" @selected((string) request('year') === (string) $year)>{{ $year }}</option>
                    @endforeach
                </select>
            </label>
            <label class="block">
                <span class="pd-label block mb-2">Reporting Month</span>
                <select name="month" class="pd-filter">
                    <option value="">All Months</option>
                    @foreach(range(1,12) as $month)
                        <option value="{{ $month }}" @selected((string) request('month') === (string) $month)>{{ \Carbon\Carbon::create()->month($month)->format('F') }}</option>
                    @endforeach
                </select>
            </label>
            <label class="block">
                <span class="pd-label block mb-2">District</span>
                <select name="district_id" class="pd-filter">
                    <option value="">All Districts</option>
                    @foreach(($districts ?? []) as $district)
                        <option value="{{ $district->id }}" @selected((string) request('district_id') === (string) $district->id)>{{ $district->name }}</option>
                    @endforeach
                    @if(empty($districts) && !request('district_id'))
                        <option value="siquijor" selected>Siquijor District</option>
                    @endif
                </select>
            </label>
            <label class="block">
                <span class="pd-label block mb-2">Campus</span>
                <select name="campus_id" class="pd-filter">
                    <option value="">All Campuses (7)</option>
                    @foreach(($campuses ?? []) as $campus)
                        <option value="{{ $campus->id }}" @selected((string) request('campus_id') === (string) $campus->id)>{{ $campus->name }}</option>
                    @endforeach
                </select>
            </label>
            <label class="block">
                <span class="pd-label block mb-2">CCL Leader</span>
                <select name="leader_id" class="pd-filter">
                    <option value="">All Leaders</option>
                    @foreach(($cclLeaders ?? []) as $leader)
                        <option value="{{ $leader->id }}" @selected((string) request('leader_id') === (string) $leader->id)>{{ $leader->name }}</option>
                    @endforeach
                </select>
            </label>
            <div class="flex gap-2">
                <a href="{{ route('dashboard') }}" class="pd-btn pd-btn-secondary">Reset</a>
                <button type="submit" class="pd-btn pd-btn-primary">Apply</button>
            </div>
        </form>
    </section>

    {{-- Main monthly accomplishment indicators --}}
    <section aria-label="Primary Ministry Statistics">
        <div class="flex items-center justify-between mb-3">
            <div>
                <h3 class="pd-section-title">Ministry Accomplishments</h3>
                <p class="pd-muted text-xs mt-1">Monthly and cumulative ministry indicators for the selected period</p>
            </div>
            <span class="pd-chip">Monthly overview</span>
        </div>
        <div class="pd-stat-grid">
            @foreach($primaryCards as $card)
                <article class="pd-panel p-5 flex flex-col justify-between gap-4">
                    <div class="flex items-center justify-between gap-3">
                        <span class="pd-label">{{ $card['label'] }}</span>
                        <span class="pd-icon"><i class="fa-solid {{ $card['icon'] }}"></i></span>
                    </div>
                    <div>
                        <p class="pd-number">{{ $format($card['value']) }}</p>
                        <p class="pd-muted text-xs mt-2">{{ $card['note'] }}</p>
                    </div>
                </article>
            @endforeach
        </div>
    </section>

    {{-- CCL milestone summary --}}
    <section aria-label="Caring Circle Lesson Milestones">
        <div class="mb-3">
            <h3 class="pd-section-title">Caring Circle Lesson Milestones</h3>
            <p class="pd-muted text-xs mt-1">Only approved lesson completions should count toward these milestones.</p>
        </div>
        <div class="pd-milestone-grid">
            @foreach($milestoneCards as $card)
                <article class="pd-panel p-4 flex items-center justify-between gap-3">
                    <div class="flex items-center gap-3 min-w-0">
                        <span class="pd-icon font-mono font-bold">{{ $card['lesson'] }}</span>
                        <div class="min-w-0">
                            <h4 class="font-bold text-sm">{{ $card['label'] }}</h4>
                            <p class="pd-muted text-xs mt-1">{{ $card['description'] }}</p>
                        </div>
                    </div>
                    <p class="pd-title text-2xl tabular-nums">{{ $format($card['value']) }}</p>
                </article>
            @endforeach
        </div>
    </section>

    {{-- Accomplishment overview and target progress --}}
    <section class="pd-overview-grid">
        <article class="pd-panel p-4 md:p-5">
            <header class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-2 mb-4">
                <div>
                    <h3 class="pd-section-title">Accomplishment Overview</h3>
                    <p class="pd-muted text-xs mt-1">Monthly ministry accomplishment summary</p>
                </div>
                <span class="pd-chip">{{ request('month') ? \Carbon\Carbon::create()->month((int) request('month'))->format('F') : now('Asia/Manila')->format('F') }} {{ request('year', now('Asia/Manila')->year) }}</span>
            </header>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 mb-5">
                <div class="rounded-lg p-4" style="background:#f6fff2">
                    <p class="pd-label">Monthly Evangelistic Contact</p>
                    <p class="pd-number mt-2">{{ $format($stats['monthly_evangelistic_contacts'] ?? 0) }}</p>
                    <p class="pd-muted text-xs mt-1">Recorded for selected month</p>
                </div>
                <div class="rounded-lg p-4" style="background:#f6fff2">
                    <p class="pd-label">Monthly CCL Sessions</p>
                    <p class="pd-number mt-2">{{ $format($stats['monthly_ccl_sessions'] ?? 0) }}</p>
                    <p class="pd-muted text-xs mt-1">Conducted sessions for selected month</p>
                </div>
                <div class="rounded-lg p-4" style="background:#f6fff2">
                    <p class="pd-label">Monthly Spiritual Interest</p>
                    <p class="pd-number mt-2">{{ $format($stats['monthly_spiritual_interest'] ?? 0) }}</p>
                    <p class="pd-muted text-xs mt-1">Recorded for selected month</p>
                </div>
                <div class="rounded-lg p-4" style="background:#f6fff2">
                    <p class="pd-label">Monthly CCL Lesson Progress</p>
                    <p class="pd-number mt-2">{{ $format($stats['monthly_ccl_lesson_progress'] ?? 0) }}</p>
                    <p class="pd-muted text-xs mt-1">Approved lesson completions for selected month</p>
                </div>
            </div>

            <div class="mb-5">
                <div class="flex items-center justify-between gap-2 mb-2">
                    <h4 class="font-bold text-sm">Monthly Trend</h4>
                    <span class="pd-muted text-xs">Monthly records supplied by the dashboard controller</span>
                </div>
                @if($monthlyRows->isNotEmpty())
                    @php
                        $maxMonthly = max(1, (float) $monthlyRows->max(function ($row) {
                            return max(
                                (float) data_get($row, 'evangelistic_contacts', 0),
                                (float) data_get($row, 'spiritual_interest', 0),
                                (float) data_get($row, 'ccl_sessions', 0)
                            );
                        }));
                    @endphp
                    <div class="pd-chart-bars" role="img" aria-label="Monthly accomplishment chart">
                        @foreach($monthlyRows as $row)
                            @php
                                $contacts = (float) data_get($row, 'evangelistic_contacts', 0);
                                $interest = (float) data_get($row, 'spiritual_interest', 0);
                                $sessions = (float) data_get($row, 'ccl_sessions', 0);
                                $height = max($contacts, $interest, $sessions) / $maxMonthly * 100;
                            @endphp
                            <div class="pd-chart-col" title="Contacts: {{ $format($contacts) }}, Spiritual Interest: {{ $format($interest) }}, CCL Sessions: {{ $format($sessions) }}">
                                <span class="pd-chart-bar" style="height:{{ max(3, $height) }}%"></span>
                                <span class="pd-chart-label">{{ data_get($row, 'month_label', data_get($row, 'month', '—')) }}</span>
                            </div>
                        @endforeach
                    </div>
                    <div class="flex flex-wrap gap-4 mt-3">
                        <span class="pd-muted text-xs"><span class="inline-block w-2 h-2 rounded-full bg-green-600 mr-1"></span>Monthly accomplishment volume</span>
                    </div>
                @else
                    <div class="rounded-lg p-5 text-center text-sm pd-muted" style="background:#f6fff2">
                        Monthly trend data will appear here when the DashboardController supplies the monthly accomplishment series.
                    </div>
                @endif
            </div>

            <h4 class="font-bold text-sm mb-2">Monthly Indicator Summary</h4>
            <div class="space-y-1">
                @foreach([
                    ['label' => 'Evangelistic Contacts', 'key' => 'monthly_evangelistic_contacts'],
                    ['label' => 'Spiritual Interest', 'key' => 'monthly_spiritual_interest'],
                    ['label' => 'Enrolled (Lessons 1–4)', 'key' => 'monthly_enrolled'],
                    ['label' => 'Decision (Lessons 5–9)', 'key' => 'monthly_decisions'],
                    ['label' => 'Graduates (Lesson 10)', 'key' => 'monthly_graduates'],
                    ['label' => 'CCL Sessions', 'key' => 'monthly_ccl_sessions'],
                ] as $item)
                    <div class="pd-funnel-row">
                        <span class="text-sm">{{ $item['label'] }}</span>
                        <strong class="tabular-nums">{{ $format($stats[$item['key']] ?? 0) }}</strong>
                    </div>
                @endforeach
            </div>
        </article>

        <article class="pd-panel p-4 md:p-5">
            <header class="mb-4">
                <h3 class="pd-section-title">Target vs. Actual</h3>
                <p class="pd-muted text-xs mt-1">Annual Siquijor District goals</p>
            </header>
            <div class="space-y-5">
                @foreach($targetCards as $targetCard)
                    @php
                        $actual = (float) ($stats[$targetCard['actual']] ?? 0);
                        $target = (float) ($stats[$targetCard['target']] ?? 0);
                        $progress = $target > 0 ? ($actual / $target) * 100 : null;
                        $barWidth = $progress === null ? 0 : min(100, max(0, $progress));
                    @endphp
                    <div>
                        <div class="flex items-start justify-between gap-3 mb-1">
                            <span class="text-sm font-bold">{{ $targetCard['label'] }}</span>
                            @if($progress !== null)
                                <span class="pd-chip">{{ number_format($progress, 1) }}%</span>
                            @else
                                <span class="text-xs text-slate-500">No target set</span>
                            @endif
                        </div>
                        <p class="pd-muted text-xs mb-2">{{ $format($actual) }} / {{ $format($target) }}</p>
                        <div class="pd-progress"><span style="width:{{ $barWidth }}%"></span></div>
                        @if($target > 0)
                            <p class="pd-muted text-xs mt-1">{{ $format(max(0, $target - $actual)) }} remaining to target</p>
                        @endif
                    </div>
                @endforeach
            </div>
            @if(\Illuminate\Support\Facades\Route::has('admin.targets.index'))
                <a href="{{ route('admin.targets.index') }}" class="inline-flex items-center gap-2 text-sm font-bold text-green-700 mt-5">Manage Targets <i class="fa-solid fa-arrow-right"></i></a>
            @endif
        </article>
    </section>

    {{-- Campus summary and recent ministry activities --}}
    <section class="pd-bottom-grid">
        <article class="pd-panel overflow-hidden">
            <header class="p-4 md:p-5 flex items-center justify-between gap-3">
                <div>
                    <h3 class="pd-section-title">Campus Summary</h3>
                    <p class="pd-muted text-xs mt-1">Actual database totals by campus</p>
                </div>
                @if(\Illuminate\Support\Facades\Route::has('admin.districts.index'))
                    <a href="{{ route('admin.districts.index') }}" class="text-xs font-bold text-green-700 whitespace-nowrap">View All <i class="fa-solid fa-arrow-right ml-1"></i></a>
                @endif
            </header>
            <div class="pd-scroll">
                <table class="pd-table">
                    <thead>
                        <tr>
                            <th>Campus</th>
                            <th class="pd-right">Contacts</th>
                            <th class="pd-right">Interest</th>
                            <th class="pd-right">Active Disciples</th>
                            <th class="pd-right">Target</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($campusSummary as $campus)
                            <tr>
                                <td class="font-semibold">{{ $campus->name ?? '—' }}</td>
                                <td class="pd-right">{{ $format(data_get($campus, 'evangelistic_contacts', data_get($campus, 'contacts', 0))) }}</td>
                                <td class="pd-right">{{ $format(data_get($campus, 'spiritual_interest', data_get($campus, 'interest', 0))) }}</td>
                                <td class="pd-right">{{ $format(data_get($campus, 'active_disciples', data_get($campus, 'active', 0))) }}</td>
                                <td class="pd-right">{{ data_get($campus, 'target_progress') !== null ? number_format((float) data_get($campus, 'target_progress'), 1).'%' : '—' }}</td>
                            </tr>
                        @empty
                            @foreach($campusNames as $campusName)
                                <tr>
                                    <td class="font-semibold">{{ $campusName }}</td>
                                    <td class="pd-right">—</td>
                                    <td class="pd-right">—</td>
                                    <td class="pd-right">—</td>
                                    <td class="pd-right">—</td>
                                </tr>
                            @endforeach
                        @endforelse
                    </tbody>
                </table>
            </div>
        </article>

        <article class="pd-panel p-4 md:p-5">
            <header class="mb-2">
                <h3 class="pd-section-title">Recent Activities</h3>
                <p class="pd-muted text-xs mt-1">Latest recorded database events</p>
            </header>
            <div>
                @forelse($recentActivities as $activity)
                    <div class="pd-activity">
                        <span class="pd-icon"><i class="fa-solid fa-clipboard-list"></i></span>
                        <div class="min-w-0 flex-1">
                            <p class="font-bold text-sm">{{ data_get($activity, 'title', 'Ministry Activity') }}</p>
                            <p class="pd-muted text-xs mt-1">{{ data_get($activity, 'description', 'Recorded ministry activity') }}</p>
                            <p class="pd-muted text-xs mt-1">{{ data_get($activity, 'created_at') ? \Carbon\Carbon::parse(data_get($activity, 'created_at'))->diffForHumans() : '—' }}</p>
                        </div>
                    </div>
                @empty
                    @forelse($recentEvangelism as $record)
                        <div class="pd-activity">
                            <span class="pd-icon"><i class="fa-solid fa-bullhorn"></i></span>
                            <div class="min-w-0 flex-1">
                                <p class="font-bold text-sm">{{ $record->name ?? 'Evangelistic Contact' }}</p>
                                <p class="pd-muted text-xs mt-1">{{ $record->location ?? $record->activity_name ?? 'Evangelism record' }}</p>
                                <p class="pd-muted text-xs mt-1">{{ $record->date_reached ? \Carbon\Carbon::parse($record->date_reached)->diffForHumans() : '—' }}</p>
                            </div>
                        </div>
                    @empty
                        <p class="pd-muted py-8 text-center text-sm">No recent ministry activities found.</p>
                    @endforelse
                @endforelse

                @foreach($recentCclSessions as $session)
                    <div class="pd-activity">
                        <span class="pd-icon"><i class="fa-solid fa-book-open"></i></span>
                        <div class="min-w-0 flex-1">
                            <p class="font-bold text-sm">CCL Session • Lesson {{ $session->lesson_number ?? '—' }}</p>
                            <p class="pd-muted text-xs mt-1">{{ data_get($session, 'disciple.name', 'Disciple') }}</p>
                            <p class="pd-muted text-xs mt-1">{{ $session->session_date ? \Carbon\Carbon::parse($session->session_date)->diffForHumans() : '—' }}</p>
                        </div>
                    </div>
                @endforeach
            </div>
        </article>
    </section>

    {{-- Recent evangelism records --}}
    <section class="pd-panel overflow-hidden">
        <header class="p-4 md:p-5 flex items-center justify-between gap-3">
            <div>
                <h3 class="pd-section-title">Recent Evangelistic Contacts</h3>
                <p class="pd-muted text-xs mt-1">Latest recorded evangelism entries</p>
            </div>
            @if(\Illuminate\Support\Facades\Route::has('admin.evangelism.index'))
                <a href="{{ route('admin.evangelism.index') }}" class="text-xs font-bold text-green-700">View Records <i class="fa-solid fa-arrow-right ml-1"></i></a>
            @endif
        </header>
        <div class="pd-scroll">
            <table class="pd-table">
                <thead>
                    <tr>
                        <th>Contact</th>
                        <th>Campus / Location</th>
                        <th>Activity Date</th>
                        <th>Spiritual Response</th>
                        <th>Approval</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($recentEvangelism as $record)
                        <tr>
                            <td class="font-semibold">{{ $record->name ?? 'Unnamed Contact' }}</td>
                            <td>{{ $record->location ?? '—' }}</td>
                            <td>{{ $record->date_reached ? \Carbon\Carbon::parse($record->date_reached)->format('M d, Y') : '—' }}</td>
                            <td>{{ $record->response ?? $record->spiritual_response ?? '—' }}</td>
                            <td>{{ ucfirst($record->approval_status ?? $record->follow_up_status ?? 'Pending') }}</td>
                        </tr>
                    @empty
                        <tr><td colspan="5" class="text-center pd-muted py-8">No recent evangelistic contacts found.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </section>
</div>
@endsection
