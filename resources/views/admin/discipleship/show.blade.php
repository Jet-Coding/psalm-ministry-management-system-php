@extends('layouts.admin')

@section('content')
<div class="space-y-6">

    {{-- Header --}}
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
        <div>
            <h1 class="text-2xl font-bold text-gray-800">Disciple Profile</h1>
            <p class="text-gray-500 mt-1">Personal information and CCL progress</p>
        </div>

        <div class="flex gap-2">
            <a href="{{ route('admin.discipleship.index') }}"
               class="px-4 py-2 border border-gray-300 rounded-lg text-gray-600 hover:bg-gray-50">
                Back to Disciples
            </a>

            <a href="{{ route('admin.discipleship.ccl-sessions.index', $discipleship) }}"
               class="px-4 py-2 bg-green-600 text-white rounded-lg hover:bg-green-700">
                View CCL Sessions
            </a>
        </div>
    </div>

    {{-- Personal Information --}}
    <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-6">
        <div class="flex flex-col md:flex-row md:items-center gap-5">

            <div class="w-16 h-16 rounded-full bg-green-100 flex items-center justify-center text-green-700 text-2xl font-bold">
                {{ strtoupper(substr($discipleship->name, 0, 1)) }}
            </div>

            <div class="flex-1">
                <h2 class="text-xl font-bold text-gray-800">
                    {{ $discipleship->name }}
                </h2>

                <p class="text-sm text-gray-500 mt-1">
                    {{ $discipleship->campus ?: 'No campus assigned' }}
                </p>
            </div>

            <a href="{{ route('admin.discipleship.edit', $discipleship) }}"
               class="px-4 py-2 bg-gray-100 text-gray-700 rounded-lg hover:bg-gray-200">
                Edit Profile
            </a>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-5 mt-6 pt-6 border-t border-gray-100">

            <div>
                <p class="text-sm text-gray-500">Email</p>
                <p class="font-medium text-gray-800 mt-1">
                    {{ $discipleship->email ?: 'Not provided' }}
                </p>
            </div>

            <div>
                <p class="text-sm text-gray-500">Phone</p>
                <p class="font-medium text-gray-800 mt-1">
                    {{ $discipleship->phone ?: 'Not provided' }}
                </p>
            </div>

            {{-- Assigned CCL Leader --}}
            <div>
                <p class="text-sm text-gray-500">Assigned CCL Leader</p>

                <p class="font-medium text-gray-800 mt-1">
                    {{ $discipleship->cclLeader?->name ?? 'No CCL Leader Assigned' }}
                </p>

                @if($discipleship->cclLeader?->campus)
                    <p class="text-xs text-gray-500 mt-1">
                        {{ $discipleship->cclLeader->campus }}
                    </p>
                @endif
            </div>

            <div>
                <p class="text-sm text-gray-500">Address</p>
                <p class="font-medium text-gray-800 mt-1">
                    {{ $discipleship->address ?: 'Not provided' }}
                </p>
            </div>

        </div>
    </div>

    {{-- CCL Progress --}}
    <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-6">

        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
            <div>
                <h2 class="text-lg font-bold text-gray-800">CCL Progress</h2>
                <p class="text-sm text-gray-500 mt-1">
                    Completed lessons are based on approved lesson completions.
                </p>
            </div>

            <div class="text-right">
                <p class="text-2xl font-bold text-green-700">
                    {{ $completedLessons }}/10
                </p>
                <p class="text-sm text-gray-500">Lessons completed</p>
            </div>
        </div>

        {{-- Progress Bar --}}
        <div class="mt-5">
            <div class="w-full bg-gray-100 rounded-full h-3 overflow-hidden">
                <div class="bg-green-600 h-3 rounded-full transition-all duration-500"
                     style="width: {{ $progressPercentage }}%">
                </div>
            </div>

            <p class="text-sm text-gray-500 mt-2">
                {{ number_format($progressPercentage, 0) }}% complete
            </p>
        </div>

        {{-- Lesson Grid --}}
        <div class="grid grid-cols-2 sm:grid-cols-5 gap-3 mt-6">

            @for($lesson = 1; $lesson <= 10; $lesson++)

                @php
                    $isCompleted = $approvedLessons->contains($lesson);
                @endphp

                <div class="border rounded-xl p-4 text-center
                    {{ $isCompleted
                        ? 'border-green-300 bg-green-50'
                        : 'border-gray-200 bg-gray-50' }}">

                    <div class="text-sm text-gray-500">Lesson</div>

                    <div class="text-xl font-bold mt-1
                        {{ $isCompleted ? 'text-green-700' : 'text-gray-400' }}">
                        {{ $lesson }}
                    </div>

                    <div class="mt-2">
                        @if($isCompleted)
                            <span class="text-xs font-semibold text-green-700">
                                Completed
                            </span>
                        @else
                            <span class="text-xs text-gray-400">
                                Not completed
                            </span>
                        @endif
                    </div>
                </div>

            @endfor

        </div>

        {{-- CCL Milestones --}}
        <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mt-6">

            {{-- CCL5 Decision --}}
            <div class="border rounded-xl p-5
                {{ $ccl5Decision ? 'border-green-300 bg-green-50' : 'border-gray-200 bg-gray-50' }}">

                <h3 class="font-semibold text-gray-800">
                    CCL5 Decision
                </h3>

                @if($ccl5Decision)
                    <span class="inline-block mt-3 px-3 py-1 text-sm rounded-full bg-green-100 text-green-700 font-medium">
                        Achieved
                    </span>
                    <p class="text-sm text-green-700 mt-2">
                        Lesson 5 has been approved and completed.
                    </p>
                @else
                    <span class="inline-block mt-3 px-3 py-1 text-sm rounded-full bg-gray-200 text-gray-600 font-medium">
                        Not Yet Achieved
                    </span>
                    <p class="text-sm text-gray-500 mt-2">
                        Awaiting approved completion of Lesson 5.
                    </p>
                @endif
            </div>

            {{-- CCL10 Graduation --}}
            <div class="border rounded-xl p-5
                {{ $ccl10Graduated ? 'border-green-300 bg-green-50' : 'border-gray-200 bg-gray-50' }}">

                <h3 class="font-semibold text-gray-800">
                    CCL10 Graduation
                </h3>

                @if($ccl10Graduated)
                    <span class="inline-block mt-3 px-3 py-1 text-sm rounded-full bg-green-100 text-green-700 font-medium">
                        Graduated
                    </span>
                    <p class="text-sm text-green-700 mt-2">
                        All 10 CCL lessons have been approved and completed.
                    </p>
                @else
                    <span class="inline-block mt-3 px-3 py-1 text-sm rounded-full bg-gray-200 text-gray-600 font-medium">
                        Not Yet Graduated
                    </span>
                    <p class="text-sm text-gray-500 mt-2">
                        Complete all 10 approved CCL lessons to qualify.
                    </p>
                @endif
            </div>

        </div>

        <div class="mt-6">
            <a href="{{ route('admin.discipleship.ccl-sessions.create', $discipleship) }}"
               class="inline-flex items-center px-4 py-2 bg-green-600 text-white rounded-lg hover:bg-green-700">
                + Record CCL Session
            </a>
        </div>

    </div>

    {{-- CCL Session History --}}
    <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-6">

        <h2 class="text-lg font-bold text-gray-800 mb-4">
            Recent CCL Sessions
        </h2>

        @if($sessions->count())

            <div class="overflow-x-auto">
                <table class="min-w-full divide-y divide-gray-200">

                    <thead class="bg-gray-50">
                        <tr>
                            <th class="px-4 py-3 text-left text-xs font-semibold text-gray-500 uppercase">Date</th>
                            <th class="px-4 py-3 text-left text-xs font-semibold text-gray-500 uppercase">Lesson</th>
                            <th class="px-4 py-3 text-left text-xs font-semibold text-gray-500 uppercase">Conducted</th>
                            <th class="px-4 py-3 text-left text-xs font-semibold text-gray-500 uppercase">Completed</th>
                            <th class="px-4 py-3 text-left text-xs font-semibold text-gray-500 uppercase">Approval</th>
                        </tr>
                    </thead>

                    <tbody class="divide-y divide-gray-100">

                        @foreach($sessions->take(5) as $session)

                            <tr>
                                <td class="px-4 py-3 text-sm text-gray-700">
                                    {{ $session->session_date->format('M d, Y') }}
                                </td>

                                <td class="px-4 py-3 text-sm font-medium text-gray-800">
                                    CCL {{ $session->lesson_number }}
                                </td>

                                <td class="px-4 py-3 text-sm">
                                    {{ $session->session_conducted ? 'Yes' : 'No' }}
                                </td>

                                <td class="px-4 py-3 text-sm">
                                    {{ $session->lesson_completed ? 'Yes' : 'No' }}
                                </td>

                                <td class="px-4 py-3 text-sm">
                                    @if($session->approval_status === 'approved')
                                        <span class="px-2 py-1 text-xs rounded-full bg-green-100 text-green-700">
                                            Approved
                                        </span>
                                    @elseif($session->approval_status === 'pending')
                                        <span class="px-2 py-1 text-xs rounded-full bg-yellow-100 text-yellow-700">
                                            Pending
                                        </span>
                                    @elseif($session->approval_status === 'rejected')
                                        <span class="px-2 py-1 text-xs rounded-full bg-red-100 text-red-700">
                                            Rejected
                                        </span>
                                    @else
                                        <span class="px-2 py-1 text-xs rounded-full bg-gray-100 text-gray-600">
                                            Not Required
                                        </span>
                                    @endif
                                </td>
                            </tr>

                        @endforeach

                    </tbody>
                </table>
            </div>

        @else

            <div class="text-center py-8 text-gray-400">
                No CCL sessions recorded yet.
            </div>

        @endif

    </div>

</div>
@endsection
