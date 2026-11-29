@extends('layouts.admin')

@section('content')
<div class="space-y-6">

    {{-- HEADER --}}
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
        <div>
            <h1 class="text-2xl font-bold text-gray-800">
                CCL Leader Profile
            </h1>
            <p class="text-sm text-gray-500 mt-1">
                Assigned disciples and leader information
            </p>
        </div>

        <div class="flex gap-2">
            <a href="{{ route('admin.ccl-leaders.index') }}"
               class="px-4 py-2 border border-gray-300 rounded-lg text-gray-600 hover:bg-gray-50">
                Back to Leaders
            </a>

            <a href="{{ route('admin.ccl-leaders.edit', $cclLeader) }}"
               class="px-4 py-2 bg-green-600 text-white rounded-lg hover:bg-green-700">
                Edit Leader
            </a>
        </div>
    </div>

    {{-- LEADER INFORMATION --}}
    <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-6">
        <div class="flex items-center gap-4">
            <div class="w-16 h-16 rounded-full bg-green-100 flex items-center justify-center text-green-700 text-2xl font-bold">
                {{ strtoupper(substr($cclLeader->name, 0, 1)) }}
            </div>

            <div>
                <h2 class="text-xl font-bold text-gray-800">
                    {{ $cclLeader->name }}
                </h2>

                <p class="text-sm text-gray-500">
                    {{ $cclLeader->campus ?: 'No campus assigned' }}
                </p>

                <span class="inline-block mt-2 px-3 py-1 text-xs font-semibold rounded-full
                    {{ $cclLeader->is_active
                        ? 'bg-green-100 text-green-700'
                        : 'bg-gray-100 text-gray-600' }}">
                    {{ $cclLeader->is_active ? 'Active' : 'Inactive' }}
                </span>
            </div>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-3 gap-5 mt-6 pt-6 border-t border-gray-100">
            <div>
                <p class="text-sm text-gray-500">Email</p>
                <p class="font-medium text-gray-800 mt-1">
                    {{ $cclLeader->email ?: 'Not provided' }}
                </p>
            </div>

            <div>
                <p class="text-sm text-gray-500">Phone</p>
                <p class="font-medium text-gray-800 mt-1">
                    {{ $cclLeader->phone ?: 'Not provided' }}
                </p>
            </div>

            <div>
                <p class="text-sm text-gray-500">Assigned Disciples</p>
                <p class="text-2xl font-bold text-green-700 mt-1">
                    {{ $disciples->total() }}
                </p>
            </div>
        </div>
    </div>

    {{-- CCL Leader Monitoring Statistics --}}
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-5 mb-6">

        {{-- Total Disciples --}}
        <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-5">
            <p class="text-sm text-gray-500">Total Assigned Disciples</p>
            <h3 class="text-3xl font-bold text-gray-800 mt-2">
                {{ $totalDisciples }}
            </h3>
        </div>

        {{-- CCL5 Decisions --}}
        <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-5">
            <p class="text-sm text-gray-500">CCL5 Decisions</p>
            <h3 class="text-3xl font-bold text-green-600 mt-2">
                {{ $ccl5Decisions }}
            </h3>
        </div>

        {{-- CCL10 Graduates --}}
        <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-5">
            <p class="text-sm text-gray-500">CCL10 Graduates</p>
            <h3 class="text-3xl font-bold text-blue-600 mt-2">
                {{ $ccl10Graduates }}
            </h3>
        </div>

    </div>

    {{-- Overall CCL Progress --}}
    <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-5 mb-6">
        <div class="flex justify-between items-center mb-3">
            <h3 class="font-semibold text-gray-800">
                Overall CCL Completion
            </h3>

            <span class="text-lg font-bold text-green-600">
                {{ number_format($overallProgress, 1) }}%
            </span>
        </div>

        <div class="w-full bg-gray-200 rounded-full h-3">
            <div
                class="bg-green-600 h-3 rounded-full transition-all duration-500"
                style="width: {{ min($overallProgress, 100) }}%">
            </div>
        </div>

        <p class="text-sm text-gray-500 mt-2">
            {{ $totalCompletedLessons }} completed lessons out of
            {{ $totalDisciples * 10 }} possible lessons.
        </p>
    </div>

    {{-- ASSIGNED DISCIPLES --}}
    <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-6">

        <h2 class="text-lg font-bold text-gray-800 mb-4">
            Assigned Disciples
        </h2>

        @if($disciples->count())

            <div class="overflow-x-auto">
                <table class="min-w-full divide-y divide-gray-200">

                    <thead class="bg-gray-50">
                        <tr>
                            <th class="px-4 py-3 text-left text-xs font-semibold text-gray-500 uppercase">
                                Name
                            </th>
                            <th class="px-4 py-3 text-left text-xs font-semibold text-gray-500 uppercase">
                                Email
                            </th>
                            <th class="px-4 py-3 text-left text-xs font-semibold text-gray-500 uppercase">
                                Phone
                            </th>
                            <th class="px-4 py-3 text-left text-xs font-semibold text-gray-500 uppercase">
                                Campus
                            </th>
                            <th class="px-4 py-3 text-left text-xs font-semibold text-gray-500 uppercase">
                                Lessons Completed
                            </th>
                            <th class="px-4 py-3 text-left text-xs font-semibold text-gray-500 uppercase">
                                CCL5 Decision
                            </th>
                            <th class="px-4 py-3 text-left text-xs font-semibold text-gray-500 uppercase">
                                CCL10 Graduation
                            </th>
                            <th class="px-4 py-3 text-left text-xs font-semibold text-gray-500 uppercase">
                                Action
                            </th>
                        </tr>
                    </thead>

                    <tbody class="divide-y divide-gray-100">

                        @foreach($disciples as $disciple)
                            <tr>
                                <td class="px-4 py-3 text-sm font-medium text-gray-800">
                                    {{ $disciple->name }}
                                </td>

                                <td class="px-4 py-3 text-sm text-gray-600">
                                    {{ $disciple->email ?: '—' }}
                                </td>

                                <td class="px-4 py-3 text-sm text-gray-600">
                                    {{ $disciple->phone ?: '—' }}
                                </td>

                                <td class="px-4 py-3 text-sm text-gray-600">
                                    {{ $disciple->campus ?: '—' }}
                                </td>
                                
                                <td class="px-4 py-3">
                                    <div class="flex items-center gap-2">
                                        <span class="text-sm font-semibold text-gray-700">
                                            {{ $disciple->completed_lessons }}/10
                                        </span>
                                        <div class="w-20 bg-gray-200 rounded-full h-2">
                                            <div
                                                class="bg-green-600 h-2 rounded-full"
                                                style="width: {{ min($disciple->progress_percentage, 100) }}%">
                                            </div>
                                        </div>
                                    </div>
                                    <p class="text-xs text-gray-500 mt-1">
                                        {{ number_format($disciple->progress_percentage, 0) }}%
                                    </p>
                                </td>

                                <td class="px-4 py-3">
                                    @if($disciple->ccl5_decision)
                                        <span class="px-2 py-1 text-xs rounded-full bg-green-100 text-green-700">
                                            Achieved
                                        </span>
                                    @else
                                        <span class="px-2 py-1 text-xs rounded-full bg-gray-100 text-gray-600">
                                            Pending
                                        </span>
                                    @endif
                                </td>

                                <td class="px-4 py-3">
                                    @if($disciple->ccl10_graduated)
                                        <span class="px-2 py-1 text-xs rounded-full bg-blue-100 text-blue-700">
                                            Graduated
                                        </span>
                                    @else
                                        <span class="px-2 py-1 text-xs rounded-full bg-gray-100 text-gray-600">
                                            Not Yet
                                        </span>
                                    @endif
                                </td>

                                <td class="px-4 py-3">
                                    <a href="{{ route('admin.discipleship.show', $disciple) }}"
                                       class="text-sm font-semibold text-green-700 hover:text-green-900">
                                        View Profile
                                    </a>
                                </td>
                            </tr>
                        @endforeach

                    </tbody>
                </table>
            </div>

            <div class="mt-5">
                {{ $disciples->links() }}
            </div>

        @else

            <div class="text-center py-10 text-gray-400">
                <p>No disciples are currently assigned to this CCL Leader.</p>
            </div>

        @endif

    </div>

</div>
@endsection