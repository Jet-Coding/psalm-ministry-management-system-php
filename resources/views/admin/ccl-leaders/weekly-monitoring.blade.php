@extends('layouts.admin')

@section('content')
<div class="space-y-6">

    <div class="flex flex-col md:flex-row md:items-center md:justify-between gap-4">
        <div>
            <h1 class="text-2xl font-bold text-gray-800">Weekly CCL Monitoring</h1>
            <p class="text-sm text-gray-500">
                Monitor weekly CCL sessions, lesson completions, and attendance.
            </p>
        </div>

        <form method="GET"
              action="{{ route('admin.ccl-leaders.weekly-monitoring') }}"
              class="flex items-center gap-2">
            <input
                type="date"
                name="week"
                value="{{ request('week', now('Asia/Manila')->toDateString()) }}"
                class="rounded-lg border-gray-300 text-sm focus:border-green-500 focus:ring-green-500"
            >

            <button type="submit"
                    class="rounded-lg bg-green-600 px-4 py-2 text-sm font-semibold text-white hover:bg-green-700">
                View Week
            </button>
        </form>
    </div>

    <div class="text-sm text-gray-500">
        Reporting period:
        <span class="font-semibold text-gray-700">
            {{ $weekStart->format('M d, Y') }} – {{ $weekEnd->format('M d, Y') }}
        </span>
    </div>

    {{-- Weekly Summary --}}
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-5">

        <div class="rounded-xl bg-white p-5 shadow-sm border border-gray-100">
            <p class="text-sm text-gray-500">Total Assigned Disciples</p>
            <h2 class="mt-2 text-3xl font-bold text-gray-800">{{ $totalDisciples }}</h2>
        </div>

        <div class="rounded-xl bg-white p-5 shadow-sm border border-gray-100">
            <p class="text-sm text-gray-500">Disciples Attended</p>
            <h2 class="mt-2 text-3xl font-bold text-green-600">{{ $totalAttended }}</h2>
            <p class="mt-1 text-xs text-gray-500">
                {{ number_format($attendancePercentage, 1) }}% attendance
            </p>
        </div>

        <div class="rounded-xl bg-white p-5 shadow-sm border border-gray-100">
            <p class="text-sm text-gray-500">Sessions Conducted</p>
            <h2 class="mt-2 text-3xl font-bold text-gray-800">{{ $totalSessions }}</h2>
        </div>

        <div class="rounded-xl bg-white p-5 shadow-sm border border-gray-100">
            <p class="text-sm text-gray-500">Approved Completed Lessons</p>
            <h2 class="mt-2 text-3xl font-bold text-green-600">{{ $totalApprovedLessons }}</h2>
        </div>

        <div class="rounded-xl bg-white p-5 shadow-sm border border-gray-100">
            <p class="text-sm text-gray-500">Pending Approvals</p>
            <h2 class="mt-2 text-3xl font-bold text-yellow-600">{{ $totalPendingApprovals }}</h2>
        </div>

        <div class="rounded-xl bg-white p-5 shadow-sm border border-gray-100">
            <p class="text-sm text-gray-500">Disciples Without Attendance</p>
            <h2 class="mt-2 text-3xl font-bold text-red-600">{{ $totalNoAttendance }}</h2>
        </div>

    </div>

    {{-- Weekly Disciple Session Breakdown --}}
    <div class="rounded-xl bg-white shadow-sm border border-gray-100 overflow-hidden">

        {{-- Weekly Monitoring Filters --}}
        <form method="GET"
            action="{{ route('admin.ccl-leaders.weekly-monitoring') }}"
            class="p-5 bg-gray-50 border-b border-gray-100">

            <input type="hidden" name="week" value="{{ request('week', now('Asia/Manila')->toDateString()) }}">

            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">

                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">
                        Search Disciple
                    </label>
                    <input
                        type="text"
                        name="disciple"
                        value="{{ $filters['disciple'] ?? '' }}"
                        placeholder="Enter disciple name"
                        class="w-full rounded-lg border-gray-300 text-sm focus:border-green-500 focus:ring-green-500"
                    >
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">
                        CCL Leader
                    </label>
                    <select
                        name="leader"
                        class="w-full rounded-lg border-gray-300 text-sm focus:border-green-500 focus:ring-green-500"
                    >
                        <option value="">All CCL Leaders</option>

                        @foreach($leaders as $leader)
                            <option
                                value="{{ $leader->id }}"
                                @selected(($filters['leader'] ?? '') == $leader->id)
                            >
                                {{ $leader->name }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">
                        Approval Status
                    </label>
                    <select
                        name="status"
                        class="w-full rounded-lg border-gray-300 text-sm focus:border-green-500 focus:ring-green-500"
                    >
                        <option value="">All Statuses</option>
                        <option value="approved" @selected(($filters['status'] ?? '') === 'approved')>Approved</option>
                        <option value="pending" @selected(($filters['status'] ?? '') === 'pending')>Pending</option>
                        <option value="rejected" @selected(($filters['status'] ?? '') === 'rejected')>Rejected</option>
                        <option value="not_required" @selected(($filters['status'] ?? '') === 'not_required')>Not Required</option>
                    </select>
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">
                        Campus
                    </label>
                    <select
                        name="campus"
                        class="w-full rounded-lg border-gray-300 text-sm focus:border-green-500 focus:ring-green-500"
                    >
                        <option value="">All Campuses</option>

                        @foreach($campuses as $campus)
                            <option
                                value="{{ $campus }}"
                                @selected(($filters['campus'] ?? '') === $campus)
                            >
                                {{ $campus }}
                            </option>
                        @endforeach
                    </select>
                </div>

            </div>

            <div class="flex flex-wrap gap-2 mt-4">
                <button
                    type="submit"
                    class="rounded-lg bg-green-600 px-5 py-2 text-sm font-semibold text-white hover:bg-green-700"
                >
                    Apply Filters
                </button>

                <a
                    href="{{ route('admin.ccl-leaders.weekly-monitoring', ['week' => request('week', now('Asia/Manila')->toDateString())]) }}"
                    class="rounded-lg border border-gray-300 bg-white px-5 py-2 text-sm font-semibold text-gray-700 hover:bg-gray-100"
                >
                    Clear Filters
                </a>
            </div>
        </form>

        <div class="p-5 border-b border-gray-100">
            <h2 class="text-lg font-bold text-gray-800">
                Weekly Disciple Session Breakdown
            </h2>
            <p class="text-sm text-gray-500">
                CCL session records for each assigned disciple during the selected week.
            </p>
        </div>

        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-gray-200">
                <thead class="bg-gray-50">
                    <tr>
                        <th class="px-5 py-3 text-left text-xs font-semibold text-gray-500 uppercase">
                            Disciple
                        </th>
                        <th class="px-5 py-3 text-left text-xs font-semibold text-gray-500 uppercase">
                            CCL Leader
                        </th>
                        <th class="px-5 py-3 text-center text-xs font-semibold text-gray-500 uppercase">
                            Lesson
                        </th>
                        <th class="px-5 py-3 text-left text-xs font-semibold text-gray-500 uppercase">
                            Session Date
                        </th>
                        <th class="px-5 py-3 text-center text-xs font-semibold text-gray-500 uppercase">
                            Conducted
                        </th>
                        <th class="px-5 py-3 text-center text-xs font-semibold text-gray-500 uppercase">
                            Completed
                        </th>
                        <th class="px-5 py-3 text-center text-xs font-semibold text-gray-500 uppercase">
                            Approval Status
                        </th>
                    </tr>
                </thead>

                <tbody class="divide-y divide-gray-100">
                    @php $hasSessions = false; @endphp

                    @foreach($weeklySessionRows as $row)
                    @php
                        $leader = $row['leader'];
                        $disciple = $row['disciple'];
                        $session = $row['session'];
                    @endphp
                    @php $hasSessions = true; @endphp

                    <tr class="hover:bg-gray-50">
                        <td class="px-5 py-4 font-medium text-gray-800 whitespace-nowrap">
                            {{ $disciple->name }}
                        </td>

                        <td class="px-5 py-4 text-gray-600 whitespace-nowrap">
                            {{ $leader->name }}
                        </td>

                        <td class="px-5 py-4 text-center">
                            Lesson {{ $session->lesson_number }}
                        </td>

                        <td class="px-5 py-4 text-gray-600 whitespace-nowrap">
                            {{ \Carbon\Carbon::parse($session->session_date)->format('M d, Y') }}
                        </td>

                        <td class="px-5 py-4 text-center">
                            @if($session->session_conducted)
                                <span class="text-green-600 font-semibold">Yes</span>
                            @else
                                <span class="text-red-600 font-semibold">No</span>
                            @endif
                        </td>

                        <td class="px-5 py-4 text-center">
                            @if($session->lesson_completed)
                                <span class="text-green-600 font-semibold">Yes</span>
                            @else
                                <span class="text-gray-400">No</span>
                            @endif
                        </td>

                        <td class="px-5 py-4 text-center">
                            @if($session->approval_status === 'approved')
                                <span class="rounded-full bg-green-100 px-3 py-1 text-xs font-semibold text-green-700">
                                    Approved
                                </span>
                            @elseif($session->approval_status === 'pending')
                                <span class="rounded-full bg-yellow-100 px-3 py-1 text-xs font-semibold text-yellow-700">
                                    Pending
                                </span>
                            @elseif($session->approval_status === 'rejected')
                                <span class="rounded-full bg-red-100 px-3 py-1 text-xs font-semibold text-red-700">
                                    Rejected
                                </span>
                            @else
                                <span class="text-gray-500 text-xs">
                                    Not Required
                                </span>
                            @endif
                        </td>
                    </tr>
                    @endforeach

                    @unless($hasSessions)
                        <tr>
                            <td colspan="7" class="px-5 py-8 text-center text-gray-500">
                                No CCL session records found for this week.
                            </td>
                        </tr>
                    @endunless
                </tbody>
            </table>
        </div>
    </div>

    {{-- Leader Performance --}}
    <div class="rounded-xl bg-white shadow-sm border border-gray-100 overflow-hidden">

        <div class="p-5 border-b border-gray-100">
            <h2 class="text-lg font-bold text-gray-800">CCL Leader Weekly Performance</h2>
            <p class="text-sm text-gray-500">
                Weekly monitoring summary for each CCL Leader.
            </p>
        </div>

        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-gray-200">
                <thead class="bg-gray-50">
                    <tr>
                        <th class="px-5 py-3 text-left text-xs font-semibold text-gray-500 uppercase">CCL Leader</th>
                        <th class="px-5 py-3 text-center text-xs font-semibold text-gray-500 uppercase">Assigned</th>
                        <th class="px-5 py-3 text-center text-xs font-semibold text-gray-500 uppercase">Attended</th>
                        <th class="px-5 py-3 text-center text-xs font-semibold text-gray-500 uppercase">Sessions</th>
                        <th class="px-5 py-3 text-center text-xs font-semibold text-gray-500 uppercase">Approved Lessons</th>
                        <th class="px-5 py-3 text-center text-xs font-semibold text-gray-500 uppercase">Pending</th>
                        <th class="px-5 py-3 text-center text-xs font-semibold text-gray-500 uppercase">No Attendance</th>
                    </tr>
                </thead>

                <tbody class="divide-y divide-gray-100">
                    @forelse($leaders as $leader)
                        <tr class="hover:bg-gray-50">
                            <td class="px-5 py-4 whitespace-nowrap">
                                <div class="font-semibold text-gray-800">{{ $leader->name }}</div>
                                <div class="text-xs text-gray-500">{{ $leader->campus }}</div>
                            </td>

                            <td class="px-5 py-4 text-center">{{ $leader->total_disciples }}</td>

                            <td class="px-5 py-4 text-center font-semibold text-green-600">
                                {{ $leader->disciples_attended }}
                            </td>

                            <td class="px-5 py-4 text-center">{{ $leader->sessions_conducted }}</td>

                            <td class="px-5 py-4 text-center font-semibold text-green-600">
                                {{ $leader->lessons_approved }}
                            </td>

                            <td class="px-5 py-4 text-center font-semibold text-yellow-600">
                                {{ $leader->pending_approvals }}
                            </td>

                            <td class="px-5 py-4 text-center font-semibold text-red-600">
                                {{ $leader->disciples_no_attendance }}
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="px-5 py-8 text-center text-gray-500">
                                No CCL Leaders found.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    {{-- Disciples Without Attendance --}}
    <div class="rounded-xl bg-white shadow-sm border border-gray-100 overflow-hidden">

        <div class="p-5 border-b border-gray-100">
            <h2 class="text-lg font-bold text-gray-800">Disciples Without Weekly Attendance</h2>
            <p class="text-sm text-gray-500">
                Assigned disciples who have no conducted CCL session during this reporting week.
            </p>
        </div>

        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-gray-200">
                <thead class="bg-gray-50">
                    <tr>
                        <th class="px-5 py-3 text-left text-xs font-semibold text-gray-500 uppercase">Disciple</th>
                        <th class="px-5 py-3 text-left text-xs font-semibold text-gray-500 uppercase">Campus</th>
                        <th class="px-5 py-3 text-left text-xs font-semibold text-gray-500 uppercase">CCL Leader</th>
                    </tr>
                </thead>

                <tbody class="divide-y divide-gray-100">
                    @php $hasNoAttendance = false; @endphp

                    @foreach($leaders as $leader)
                        @foreach($leader->no_attendance_disciples as $disciple)
                            @php $hasNoAttendance = true; @endphp

                            <tr class="hover:bg-gray-50">
                                <td class="px-5 py-4 font-medium text-gray-800">
                                    {{ $disciple->name }}
                                </td>
                                <td class="px-5 py-4 text-gray-600">
                                    {{ $disciple->campus ?? '—' }}
                                </td>
                                <td class="px-5 py-4 text-gray-600">
                                    {{ $leader->name }}
                                </td>
                            </tr>
                        @endforeach
                    @endforeach

                    @unless($hasNoAttendance)
                        <tr>
                            <td colspan="3" class="px-5 py-8 text-center text-gray-500">
                                All assigned disciples have attended at least one CCL session this week.
                            </td>
                        </tr>
                    @endunless
                </tbody>
            </table>
        </div>
    </div>

</div>
@endsection