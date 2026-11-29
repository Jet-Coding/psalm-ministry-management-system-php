@extends('layouts.admin')

@section('content')
<div class="space-y-6">

    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
        <div>
            <h1 class="text-2xl font-bold text-green-700">CCL Session History</h1>
            <p class="text-gray-500 mt-1">
                Disciple: {{ $discipleship->name }}
            </p>
        </div>

        <div class="flex gap-2">
            <a href="{{ route('admin.discipleship.index') }}"
               class="rounded-lg border border-green-200 px-4 py-2 text-green-700 transition hover:bg-green-100">
                Back to Disciples
            </a>

            <a href="{{ route('admin.discipleship.ccl-sessions.create', $discipleship) }}"
               class="rounded-lg bg-green-700 px-4 py-2 font-semibold text-white shadow-sm transition hover:bg-green-600">
                + Record Session
            </a>
        </div>
    </div>

    @if (session('success'))
        <div class="rounded-lg border border-green-200 bg-green-100/60 p-4 text-green-800">
            {{ session('success') }}
        </div>
    @endif

    <div class="overflow-hidden rounded-xl border border-green-100 bg-white shadow-sm">
        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-gray-200">
                <thead class="bg-green-100/60">
                    <tr>
                        <th class="px-5 py-3 text-left text-xs font-semibold text-green-700 uppercase">Date</th>
                        <th class="px-5 py-3 text-left text-xs font-semibold text-green-700 uppercase">Lesson</th>
                        <th class="px-5 py-3 text-left text-xs font-semibold text-green-700 uppercase">Conducted</th>
                        <th class="px-5 py-3 text-left text-xs font-semibold text-green-700 uppercase">Completed</th>
                        <th class="px-5 py-3 text-left text-xs font-semibold text-green-700 uppercase">Approval</th>
                        <th class="px-5 py-3 text-left text-xs font-semibold text-green-700 uppercase">Submitted By</th>
                        <th class="px-5 py-4">Actions</th>
                    </tr>
                </thead>
                
                <tbody class="divide-y divide-gray-100">
                    @forelse ($sessions as $session)
                        <tr class="transition hover:bg-green-100/40">
                            <td class="px-5 py-4 text-sm text-gray-700">
                                {{ $session->session_date->format('M d, Y') }}
                            </td>

                            <td class="px-5 py-4 text-sm font-medium text-gray-800">
                                Lesson {{ $session->lesson_number }}
                            </td>

                            <td class="px-5 py-4 text-sm">
                                {{ $session->session_conducted ? 'Yes' : 'No' }}
                            </td>

                            <td class="px-5 py-4 text-sm">
                                {{ $session->lesson_completed ? 'Yes' : 'No' }}
                            </td>

                            <td class="px-5 py-4 text-sm">
                                @php
                                    $statusColors = [
                                        'pending' => 'bg-amber-100 text-amber-800',
                                        'approved' => 'bg-green-100 text-green-700',
                                        'rejected' => 'bg-red-100 text-red-700',
                                        'not_required' => 'bg-gray-100 text-gray-700',
                                    ];
                                @endphp

                                <span class="px-2.5 py-1 rounded-full text-xs font-semibold {{ $statusColors[$session->approval_status] ?? 'bg-gray-100 text-gray-700' }}">
                                    {{ ucfirst(str_replace('_', ' ', $session->approval_status)) }}
                                </span>
                            </td>

                            <td class="px-5 py-4 text-sm text-gray-700">
                                {{ $session->submitter?->name ?? 'Unknown' }}
                            </td>

                            <td class="px-5 py-4">
                                <div class="flex flex-col gap-2 min-w-36">

                                    @if($session->approval_status !== 'approved')
                                        <a href="{{ route('admin.discipleship.ccl-sessions.edit', [$discipleship, $session]) }}"
                                        class="rounded-lg bg-green-100 px-3 py-2 text-center text-xs font-semibold text-green-700 transition hover:bg-green-200">
                                            <i class="fa-solid fa-pen mr-1"></i>
                                            Edit
                                        </a>

                                        <form method="POST"
                                            action="{{ route('admin.discipleship.ccl-sessions.destroy', [$discipleship, $session]) }}"
                                            onsubmit="return confirm('Are you sure you want to delete this CCL session?')">
                                            @csrf
                                            @method('DELETE')

                                            <button type="submit"
                                                    class="w-full px-3 py-2 rounded-lg bg-red-50 text-red-700 text-xs font-semibold hover:bg-red-100">
                                                <i class="fa-solid fa-trash mr-1"></i>
                                                Delete
                                            </button>
                                        </form>
                                    @else
                                        <span class="text-green-700 text-xs font-semibold">
                                            <i class="fa-solid fa-lock mr-1"></i>
                                            Approved — Locked
                                        </span>
                                    @endif

                                    @if($session->approval_status === 'pending')
                                        <form method="POST"
                                            action="{{ route('admin.discipleship.ccl-sessions.approve', [$discipleship, $session]) }}"
                                            onsubmit="return confirm('Approve this CCL lesson completion?')">
                                            @csrf

                                            <button type="submit"
                                                    class="w-full rounded-lg bg-green-700 px-3 py-2 text-xs font-semibold text-white transition hover:bg-green-600">
                                                <i class="fa-solid fa-check mr-1"></i>
                                                Approve
                                            </button>
                                        </form>

                                        <form method="POST"
                                            action="{{ route('admin.discipleship.ccl-sessions.reject', [$discipleship, $session]) }}"
                                            onsubmit="return confirm('Reject this CCL lesson completion?')">
                                            @csrf

                                            <input type="text"
                                                name="rejection_reason"
                                                required
                                                maxlength="2000"
                                                placeholder="Reason for rejection"
                                                class="mb-1 w-full rounded-lg border-gray-200 text-xs focus:border-green-600 focus:ring-green-600">

                                            <button type="submit"
                                                    class="w-full px-3 py-2 rounded-lg bg-red-600 text-white text-xs font-semibold hover:bg-red-700">
                                                <i class="fa-solid fa-xmark mr-1"></i>
                                                Reject
                                            </button>
                                        </form>
                                    @elseif($session->approval_status === 'rejected')
                                        <div class="text-red-700 text-xs">
                                            <i class="fa-solid fa-circle-xmark mr-1"></i>
                                            Rejected

                                            @if($session->rejection_reason)
                                                <p class="text-gray-500 mt-1">
                                                    {{ $session->rejection_reason }}
                                                </p>
                                            @endif
                                        </div>
                                    @endif
                                </div>
                            </td>
                        </tr>

                        @if($session->notes)
                            <tr class="bg-green-100/40">
                                <td colspan="7" class="px-5 py-3 text-sm text-gray-600">
                                    <strong>Notes:</strong> {{ $session->notes }}
                                </td>
                            </tr>
                        @endif

                    @empty
                        <tr>
                            <td colspan="7" class="px-5 py-8 text-center text-gray-500">
                                No CCL sessions recorded yet.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="border-t border-green-100 p-4">
            {{ $sessions->links() }}
        </div>
    </div>
</div>
@endsection
