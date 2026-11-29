
@extends('layouts.admin')

@section('title', 'Dashboard')

@section('content')
@php
    // Safe defaults until the DashboardController supplies live data.
    $stats = $stats ?? [];

    $evangelismCards = [
        ['label' => 'Evangelistic Contacts', 'key' => 'total_evangelistic_contacts', 'icon' => 'fa-bullhorn'],
        ['label' => 'Spiritual Interest', 'key' => 'total_spiritual_interest', 'icon' => 'fa-heart'],
        ['label' => 'Monthly Contacts', 'key' => 'monthly_evangelistic_contacts', 'icon' => 'fa-calendar-days'],
        ['label' => 'Monthly Spiritual Interest', 'key' => 'monthly_spiritual_interest', 'icon' => 'fa-hand-holding-heart'],
        ['label' => 'Year-to-Date Contacts', 'key' => 'yearly_evangelistic_contacts', 'icon' => 'fa-chart-line'],
        ['label' => 'Year-to-Date Spiritual Interest', 'key' => 'yearly_spiritual_interest', 'icon' => 'fa-chart-column'],
    ];

    $discipleshipCards = [
        ['label' => 'Total Discipleship Records', 'key' => 'total_enrolled', 'icon' => 'fa-user-plus'],
        ['label' => 'Records Added in Period', 'key' => 'discipleship_records_added', 'icon' => 'fa-calendar-plus'],
        ['label' => 'Total Decisions', 'key' => 'total_decisions', 'icon' => 'fa-heart-circle-check'],
        ['label' => 'Total Graduates', 'key' => 'total_graduates', 'icon' => 'fa-graduation-cap'],
        ['label' => 'Active Disciples', 'key' => 'active_disciples', 'icon' => 'fa-people-group'],
        ['label' => 'Active CCL Leaders', 'key' => 'active_ccl_leaders', 'icon' => 'fa-user-check'],
        ['label' => 'Disciples Needing Follow-up', 'key' => 'disciples_needing_followup', 'icon' => 'fa-clock'],
        ['label' => 'Total CCL Sessions', 'key' => 'total_ccl_sessions', 'icon' => 'fa-book-open'],
    ];

    $weeklyCards = [
        ['label' => 'Leaders Active This Week', 'key' => 'leaders_active_this_week', 'icon' => 'fa-circle-check'],
        ['label' => 'Leaders Without Activity', 'key' => 'leaders_without_activity', 'icon' => 'fa-user-clock'],
        ['label' => 'Leaders Needing Follow-up', 'key' => 'leaders_needing_followup', 'icon' => 'fa-bell'],
        ['label' => 'Disciples Taking CCL', 'key' => 'disciples_currently_taking_ccl', 'icon' => 'fa-book-open-reader'],
        ['label' => 'Disciples Without Recent Activity', 'key' => 'disciples_without_recent_activity', 'icon' => 'fa-calendar-xmark'],
        ['label' => 'Disciples With No Recent Progress', 'key' => 'disciples_with_no_recent_progress', 'icon' => 'fa-chart-line'],
    ];
@endphp

{{-- PAGE INTRO --}}
<div class="flex flex-col md:flex-row md:items-center md:justify-between gap-4 mb-8">
    <div>
        <p class="text-sm font-semibold text-green-700 mb-1">
            MINISTRY OVERVIEW
        </p>
        <h2 class="text-2xl font-bold tracking-tight text-slate-800 dark:text-white">
            Welcome to Phiplippine Student Alliance Lay Movement Inc. (PSALM)
        </h2>
        <p class="text-sm text-slate-500 mt-1">
            Ministry reporting and monitoring dashboard.
        </p>
    </div>

    <div class="text-sm text-slate-500">
        <i class="fa-regular fa-calendar mr-2 text-green-600"></i>
        {{ now()->timezone('Asia/Manila')->format('F d, Y') }}
    </div>
</div>

{{-- REPORT FILTERS --}}
<div class="glass-panel rounded-2xl p-5 mb-8">
    <div class="flex items-center gap-2 mb-4">
        <h3 class="font-bold text-slate-800 dark:text-white">Report Filters</h3>
    </div>

    <form method="GET" action="{{ route('dashboard') }}"
          class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-2 gap-4">

        <div>
            <label class="block text-xs font-semibold text-slate-500 mb-2">Reporting Year</label>
            <select name="year"
                    class="w-full rounded-xl border-slate-200 dark:border-white/10 dark:bg-slate-900 text-sm focus:border-green-500 focus:ring-green-500">
                <option value="">All Years</option>
                @foreach(($years ?? []) as $year)
                    <option value="{{ $year }}" @selected(request('year') == $year)>
                        {{ $year }}
                    </option>
                @endforeach
            </select>
        </div>

        <div>
            <label class="block text-xs font-semibold text-slate-500 mb-2">Month</label>
            <select name="month"
                    class="w-full rounded-xl border-slate-200 dark:border-white/10 dark:bg-slate-900 text-sm focus:border-green-500 focus:ring-green-500">
                <option value="">All Months</option>
                @foreach(range(1, 12) as $month)
                    <option value="{{ $month }}" @selected(request('month') == $month)>
                        {{ \Carbon\Carbon::create()->month($month)->format('F') }}
                    </option>
                @endforeach
            </select>
        </div>

        <div class="sm:col-span-2 flex justify-end gap-2">
            <a href="{{ route('dashboard') }}"
               class="px-4 py-2.5 rounded-xl border border-slate-200 dark:border-white/10 text-sm font-semibold text-slate-600 dark:text-slate-300 hover:bg-slate-50 dark:hover:bg-white/5">
                Reset
            </a>
            <button type="submit"
                class="px-5 py-2.5 rounded-xl bg-green-600 hover:bg-green-700 text-white text-sm font-semibold shadow-lg shadow-green-600/20">
                Apply Filters
            </button>
        </div>
    </form>
</div>

<div class="rounded-xl border border-amber-200 bg-amber-50 text-amber-800 px-4 py-3 text-sm mb-6">
    Some ministry metrics and leader-level monitoring are placeholders until the database includes the required relationships and milestone fields. The live counts currently use the existing Evangelism, Discipleship, and CCL session records.
</div>

{{-- REUSABLE STAT CARD STYLE --}}
{{-- EVANGELISM --}}
<div class="mb-8">
    <div class="flex items-center justify-between mb-4">
        <div>
            <h3 class="text-lg font-bold text-slate-800 dark:text-white">
                Evangelism
            </h3>
            <p class="text-xs text-slate-500 mt-1">Gospel-sharing and spiritual response overview</p>
        </div>
        <a href="{{ \Illuminate\Support\Facades\Route::has('admin.evangelism.index') ? route('admin.evangelism.index') : '#' }}"
           class="text-xs font-semibold text-green-600 hover:text-green-700">
            View Records <i class="fa-solid fa-arrow-right ml-1"></i>
        </a>
    </div>

    <div class="grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-3 gap-4">
        @foreach($evangelismCards as $card)
            <div class="glass-panel rounded-2xl p-5 hover:shadow-lg hover:shadow-green-900/5 transition-all">
                <div class="flex items-center justify-between">
                    <span class="text-xs text-slate-400">Report total</span>
                </div>
                <p class="text-sm text-slate-500 mt-4">{{ $card['label'] }}</p>
                <h4 class="text-3xl font-extrabold text-slate-800 dark:text-white mt-1">
                    {{ number_format($stats[$card['key']] ?? 0) }}
                </h4>
            </div>
        @endforeach
    </div>
</div>

{{-- DISCIPLESHIP --}}
<div class="mb-8">
    <div class="flex items-center justify-between mb-4">
        <div>
            <h3 class="text-lg font-bold text-slate-800 dark:text-white">
                Discipleship & CCL
            </h3>
            <p class="text-xs text-slate-500 mt-1">Disciples, CCL leaders, milestones, and sessions</p>
        </div>
        <a href="{{ \Illuminate\Support\Facades\Route::has('admin.discipleship.index') ? route('admin.discipleship.index') : '#' }}"
           class="text-xs font-semibold text-green-600 hover:text-green-700">
            View Disciples <i class="fa-solid fa-arrow-right ml-1"></i>
        </a>
    </div>

    <div class="grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-4 gap-4">
        @foreach($discipleshipCards as $card)
            <div class="glass-panel rounded-2xl p-5 hover:shadow-lg hover:shadow-green-900/5 transition-all">
                <p class="text-sm text-slate-500 mt-4">{{ $card['label'] }}</p>
                <h4 class="text-3xl font-extrabold text-slate-800 dark:text-white mt-1">
                    {{ number_format($stats[$card['key']] ?? 0) }}
                </h4>
            </div>
        @endforeach
    </div>
</div>

{{-- TARGETS AND DISTRICT/CAMPUS OVERVIEW --}}
<div class="mb-8">
    <div class="flex items-center justify-between mb-4">
        <div>
            <h3 class="text-lg font-bold text-slate-800 dark:text-white">Targets & District Overview</h3>
            <p class="text-xs text-slate-500 mt-1">Central targets and registered district/campus counts for the selected reporting period</p>
        </div>
        @if(\Illuminate\Support\Facades\Route::has('admin.targets.index'))
            <a href="{{ route('admin.targets.index', ['year' => request('year') ?: now()->year]) }}" class="text-xs font-semibold text-green-600 hover:text-green-700">View Targets <i class="fa-solid fa-arrow-right ml-1"></i></a>
        @endif
    </div>
    <div class="grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-3 gap-4">
        @foreach([
            ['label' => 'Central Evangelism Target', 'key' => 'target_evangelistic_contacts'],
            ['label' => 'Central Enrollment Target', 'key' => 'target_enrolled'],
            ['label' => 'Spiritual Interest Target', 'key' => 'target_spiritual_interest'],
            ['label' => 'Decision Target', 'key' => 'target_decisions'],
            ['label' => 'Graduates Target', 'key' => 'target_graduates'],
            ['label' => 'Active Districts', 'key' => 'active_districts'],
            ['label' => 'Active Campuses', 'key' => 'active_campuses'],
        ] as $card)
            <div class="glass-panel rounded-2xl p-5">
                <p class="text-sm text-slate-500">{{ $card['label'] }}</p>
                <h4 class="text-3xl font-extrabold text-slate-800 dark:text-white mt-2">{{ number_format($stats[$card['key']] ?? 0) }}</h4>
            </div>
        @endforeach
    </div>
</div>

<div class="mb-8">
    <div class="mb-4">
        <h3 class="text-lg font-bold text-slate-800 dark:text-white">Actual vs Central Target</h3>
        <p class="text-xs text-slate-500 mt-1">
            {{ request('month') ? \Carbon\Carbon::create()->month((int) request('month'))->format('F') . ' ' : '' }}{{ request('year') ?: now()->year }} performance using recorded Evangelism and Discipleship entries
        </p>
    </div>

    <div class="grid grid-cols-1 xl:grid-cols-2 gap-4">
        @foreach([
            ['label' => 'Evangelistic Contacts', 'actual' => 'actual_evangelistic_contacts', 'target' => 'target_evangelistic_contacts', 'progress' => 'evangelism_target_progress'],
        ] as $comparison)
            @php
                $actual = (int) ($stats[$comparison['actual']] ?? 0);
                $target = (int) ($stats[$comparison['target']] ?? 0);
                $progress = $stats[$comparison['progress']] ?? null;
                $barWidth = $progress === null ? 0 : min(100, max(0, $progress));
            @endphp
            <div class="glass-panel rounded-2xl p-5">
                <div class="flex items-start justify-between gap-3">
                    <div>
                        <p class="text-sm font-semibold text-slate-700 dark:text-slate-200">{{ $comparison['label'] }}</p>
                        <p class="text-xs text-slate-500 mt-1">Actual recorded vs target</p>
                    </div>
                    @if($progress !== null)
                        <span class="rounded-full bg-green-100 text-green-700 px-3 py-1 text-xs font-bold">{{ number_format($progress, 1) }}%</span>
                    @else
                        <span class="rounded-full bg-slate-100 text-slate-500 px-3 py-1 text-xs font-semibold">No target set</span>
                    @endif
                </div>
                <div class="flex items-end gap-2 mt-5">
                    <span class="text-3xl font-extrabold text-slate-800 dark:text-white">{{ number_format($actual) }}</span>
                    <span class="text-sm text-slate-400 mb-1">/ {{ number_format($target) }} target</span>
                </div>
                <div class="w-full h-2.5 rounded-full bg-slate-100 dark:bg-slate-700 mt-4 overflow-hidden">
                    <div class="h-full rounded-full bg-emerald-500 transition-all"
                        style="width: {{ $barWidth }}%">
                    </div>
                </div>
                @if($target > 0)
                    <p class="text-xs text-slate-500 mt-2">{{ number_format(max(0, $target - $actual)) }} remaining to reach target</p>
                @else
                    <p class="text-xs text-slate-500 mt-2">Set a central target to display achievement progress.</p>
                @endif
            </div>
        @endforeach
    </div>
</div>

<div class="rounded-xl border border-amber-200 bg-amber-50 text-amber-800 px-4 py-3 text-sm mb-6">
    Actual-vs-target progress is currently available for Evangelistic Contacts only. The Discipleship module has a record creation timestamp but no verified enrollment date, so records added are not treated as official enrollment actuals. Spiritual Interest, Decisions, and Graduates remain target-only indicators because the source records do not contain verified outcome fields. District/campus target achievement is not yet available because Evangelism and Discipleship records do not store district/campus IDs.
</div>

{{-- DISTRICT AND CAMPUS TARGET ALLOCATIONS --}}
<div class="mb-8 space-y-5">
    <div>
        <h3 class="text-lg font-bold text-slate-800 dark:text-white">District & Campus Target Allocations</h3>
        <p class="text-xs text-slate-500 mt-1">Targets assigned to each district and campus for {{ request('month') ? \Carbon\Carbon::create()->month((int) request('month'))->format('F') . ' ' : '' }}{{ request('year') ?: now()->year }}</p>
    </div>

    <div class="glass-panel rounded-2xl overflow-hidden">
        <div class="px-5 py-4 border-b border-slate-100 dark:border-white/5">
            <h4 class="font-semibold text-slate-800 dark:text-white">District Targets</h4>
        </div>
        <div class="overflow-x-auto">
            <table class="min-w-full text-sm">
                <thead class="bg-slate-50 dark:bg-slate-800/60 text-xs uppercase text-slate-500">
                    <tr>
                        <th class="px-5 py-3 text-left font-semibold">District</th>
                        <th class="px-4 py-3 text-right font-semibold">Evangelism</th>
                        <th class="px-4 py-3 text-right font-semibold">Spiritual Interest</th>
                        <th class="px-4 py-3 text-right font-semibold">Enrollment</th>
                        <th class="px-4 py-3 text-right font-semibold">Decisions</th>
                        <th class="px-5 py-3 text-right font-semibold">Graduates</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100 dark:divide-white/5">
                    @forelse(($districtTargetSummary ?? collect()) as $district)
                        <tr>
                            <td class="px-5 py-3 font-medium text-slate-700 dark:text-slate-200">{{ $district->name }}</td>
                            @foreach(['evangelistic_contacts', 'spiritual_interest', 'enrolled', 'decision', 'graduates'] as $indicator)
                                <td class="px-4 py-3 text-right text-slate-600 dark:text-slate-300 tabular-nums">{{ number_format($district->targets[$indicator] ?? 0) }}</td>
                            @endforeach
                        </tr>
                    @empty
                        <tr><td colspan="6" class="px-5 py-6 text-center text-slate-400">No districts have been registered.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <div class="glass-panel rounded-2xl overflow-hidden">
        <div class="px-5 py-4 border-b border-slate-100 dark:border-white/5">
            <h4 class="font-semibold text-slate-800 dark:text-white">Campus Targets</h4>
        </div>
        <div class="overflow-x-auto">
            <table class="min-w-full text-sm">
                <thead class="bg-slate-50 dark:bg-slate-800/60 text-xs uppercase text-slate-500">
                    <tr>
                        <th class="px-5 py-3 text-left font-semibold">Campus</th>
                        <th class="px-4 py-3 text-right font-semibold">Evangelism</th>
                        <th class="px-4 py-3 text-right font-semibold">Spiritual Interest</th>
                        <th class="px-4 py-3 text-right font-semibold">Enrollment</th>
                        <th class="px-4 py-3 text-right font-semibold">Decisions</th>
                        <th class="px-5 py-3 text-right font-semibold">Graduates</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100 dark:divide-white/5">
                    @forelse(($campusTargetSummary ?? collect()) as $campus)
                        <tr>
                            <td class="px-5 py-3 font-medium text-slate-700 dark:text-slate-200">{{ $campus->name }}</td>
                            @foreach(['evangelistic_contacts', 'spiritual_interest', 'enrolled', 'decision', 'graduates'] as $indicator)
                                <td class="px-4 py-3 text-right text-slate-600 dark:text-slate-300 tabular-nums">{{ number_format($campus->targets[$indicator] ?? 0) }}</td>
                            @endforeach
                        </tr>
                    @empty
                        <tr><td colspan="6" class="px-5 py-6 text-center text-slate-400">No campuses have been registered.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>

{{-- WEEKLY MONITORING --}}
<div class="mb-8">
    <div class="mb-4">
        <h3 class="text-lg font-bold text-slate-800 dark:text-white">
            Weekly Monitoring
        </h3>
        <p class="text-xs text-slate-500 mt-1">
            Weekly CCL activity and disciple follow-up overview
        </p>
    </div>

    <div class="grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-3 gap-4">
        @foreach($weeklyCards as $card)
            <div class="glass-panel rounded-2xl p-5">
                <p class="text-sm text-slate-500 mt-4">{{ $card['label'] }}</p>
                <h4 class="text-3xl font-extrabold text-slate-800 dark:text-white mt-1">
                    {{ number_format($stats[$card['key']] ?? 0) }}
                </h4>
            </div>
        @endforeach
    </div>
</div>

{{-- RECENT EVANGELISM ACTIVITIES --}}
<div class="glass-panel rounded-3xl overflow-hidden mb-8">
    <div class="p-5 md:p-6 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3 border-b border-slate-100 dark:border-white/5">
        <div>
            <h3 class="font-bold text-slate-800 dark:text-white">Recent Gospel-sharing Activities</h3>
            <p class="text-xs text-slate-500 mt-1">Latest recorded evangelism activities</p>
        </div>

        @if(\Illuminate\Support\Facades\Route::has('admin.evangelism.index'))
            <a href="{{ route('admin.evangelism.index') }}"
               class="text-sm font-semibold text-green-600 hover:text-green-700">
                View all <i class="fa-solid fa-arrow-right ml-1"></i>
            </a>
        @endif
    </div>

    <div class="overflow-x-auto">
        <table class="w-full text-left">
            <thead>
                <tr class="bg-slate-50/70 dark:bg-white/5 text-[11px] uppercase tracking-wider text-slate-400">
                    <th class="px-6 py-4 font-semibold">Contact</th>
                    <th class="px-6 py-4 font-semibold">Campus / District</th>
                    <th class="px-6 py-4 font-semibold">Evangelist</th>
                    <th class="px-6 py-4 font-semibold">Date</th>
                    <th class="px-6 py-4 font-semibold">Approval</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-100 dark:divide-white/5">
                @forelse(($recentEvangelism ?? []) as $record)
                    <tr class="hover:bg-slate-50/70 dark:hover:bg-white/5">
                        <td class="px-6 py-4">
                            <p class="text-sm font-semibold text-slate-700 dark:text-slate-200">
                                {{ $record->name ?? 'Unnamed Contact' }}
                            </p>
                            <p class="text-xs text-slate-400">
                                {{ $record->activity_name ?? 'Evangelism activity' }}
                            </p>
                        </td>
                        <td class="px-6 py-4 text-sm text-slate-500">
                            {{ $record->location ?? '—' }}
                        </td>
                        <td class="px-6 py-4 text-sm text-slate-500">
                            —
                        </td>
                        <td class="px-6 py-4 text-sm text-slate-500">
                            {{ $record->date_reached ? \Carbon\Carbon::parse($record->date_reached)->format('M d, Y') : '—' }}
                        </td>
                        <td class="px-6 py-4">
                            @php($approval = $record->follow_up_status ?? 'pending')
                            <span class="inline-flex px-3 py-1 rounded-full text-xs font-semibold
                                {{ $approval === 'approved'
                                    ? 'bg-green-100 text-green-700'
                                    : ($approval === 'rejected'
                                        ? 'bg-rose-100 text-rose-700'
                                        : 'bg-amber-100 text-amber-700') }}">
                                {{ ucfirst($approval) }}
                            </span>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="5" class="px-6 py-12 text-center">
                            <div class="w-12 h-12 mx-auto rounded-2xl bg-slate-100 dark:bg-white/5 flex items-center justify-center text-slate-400 mb-3">
                                <i class="fa-solid fa-inbox text-xl"></i>
                            </div>
                            <p class="text-sm font-semibold text-slate-500">No recent activities found</p>
                            <p class="text-xs text-slate-400 mt-1">Recorded gospel-sharing activities will appear here.</p>
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

{{-- WEEKLY LEADER MONITORING TABLE --}}
<div class="glass-panel rounded-3xl overflow-hidden">
    <div class="p-5 md:p-6 border-b border-slate-100 dark:border-white/5">
        <h3 class="font-bold text-slate-800 dark:text-white">CCL Leader Weekly Activity</h3>
        <p class="text-xs text-slate-500 mt-1">
            Operational overview of leader activity for the current week
        </p>
    </div>

    <div class="overflow-x-auto">
        <table class="w-full text-left">
            <thead>
                <tr class="bg-slate-50/70 dark:bg-white/5 text-[11px] uppercase tracking-wider text-slate-400">
                    <th class="px-6 py-4 font-semibold">CCL Leader</th>
                    <th class="px-6 py-4 font-semibold">Total Disciples</th>
                    <th class="px-6 py-4 font-semibold">Sessions This Week</th>
                    <th class="px-6 py-4 font-semibold">Last Activity</th>
                    <th class="px-6 py-4 font-semibold">Weekly Status</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-100 dark:divide-white/5">
                @forelse(($weeklyLeaderActivity ?? []) as $leader)
                    <tr class="hover:bg-slate-50/70 dark:hover:bg-white/5">
                        <td class="px-6 py-4">
                            <p class="text-sm font-semibold text-slate-700 dark:text-slate-200">
                                {{ $leader->name }}
                            </p>
                            <p class="text-xs text-slate-400">
                                {{ $leader->campus ?? '—' }}
                            </p>
                        </td>
                        <td class="px-6 py-4 text-sm text-slate-600 dark:text-slate-300">
                            {{ $leader->total_disciples ?? 0 }}
                        </td>
                        <td class="px-6 py-4 text-sm text-slate-600 dark:text-slate-300">
                            {{ $leader->sessions_this_week ?? 0 }}
                        </td>
                        <td class="px-6 py-4 text-sm text-slate-500">
                            {{ $leader->last_activity
                                ? \Carbon\Carbon::parse($leader->last_activity)->format('M d, Y')
                                : 'No recorded activity' }}
                        </td>
                        <td class="px-6 py-4">
                            @php($status = $leader->weekly_status ?? 'No Activity')
                            <span class="inline-flex px-3 py-1 rounded-full text-xs font-semibold
                                {{ $status === 'Active'
                                    ? 'bg-green-100 text-green-700'
                                    : 'bg-amber-100 text-amber-700' }}">
                                {{ $status }}
                            </span>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="5" class="px-6 py-10 text-center text-sm text-slate-400">
                            No weekly leader monitoring data available.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
