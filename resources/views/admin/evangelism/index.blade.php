@extends('layouts.admin')

@section('title', 'Evangelism')

@section('content')
@php
    $stats = $stats ?? [];

    $records = $records ?? $evangelisms ?? null;

    $totalContacts = $stats['total_contacts'] ?? 0;
    $totalInterest = $stats['total_spiritual_interest'] ?? 0;
    $pendingApprovals = $stats['pending_approvals'] ?? 0;
    $approvedRecords = $stats['approved_records'] ?? 0;

    $approvalColors = [
        'approved' => 'bg-green-100 text-green-700',
        'pending' => 'bg-amber-100 text-amber-700',
        'rejected' => 'bg-red-100 text-red-700',
    ];
@endphp

<div class="space-y-6">

    {{-- PAGE HEADER --}}
    <div class="flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
        <div>
            <div class="flex items-center gap-2 text-sm text-green-700">
                <span>PSALM</span>
                <i class="fa-solid fa-chevron-right text-xs"></i>
                <span>Evangelism</span>
            </div>

            <h1 class="mt-2 text-2xl font-bold text-gray-900">
                Evangelism Management
            </h1>

            <p class="mt-1 text-sm text-gray-500">
                Record and monitor Gospel-sharing and spiritual decisions.
            </p>
        </div>

        @if(Route::has('admin.evangelism.create'))
            <a href="{{ route('admin.evangelism.create') }}"
               class="inline-flex items-center justify-center gap-2 rounded-xl bg-green-600 px-5 py-3 text-sm font-semibold text-white shadow-sm transition hover:bg-green-700">
                <i class="fa-solid fa-plus"></i>
                Evangelism
            </a>
        @endif
    </div>

    {{-- SUMMARY CARDS --}}
    <div class="grid grid-cols-1 gap-4 sm:grid-cols-2 xl:grid-cols-4">

        <div class="rounded-2xl border border-gray-100 bg-white p-5 shadow-sm">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-sm font-medium text-gray-500">Evangelistic Contacts</p>
                    <h2 class="mt-2 text-3xl font-bold text-gray-900">
                        {{ number_format($totalContacts) }}
                    </h2>
                    <p class="mt-1 text-xs text-gray-400">Shared with the Gospel</p>
                </div>
            </div>
        </div>

        <div class="rounded-2xl border border-gray-100 bg-white p-5 shadow-sm">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-sm font-medium text-gray-500">Spiritual Interest</p>
                    <h2 class="mt-2 text-3xl font-bold text-gray-900">
                        {{ number_format($totalInterest) }}
                    </h2>
                    <p class="mt-1 text-xs text-gray-400">Accepted Jesus Christ</p>
                </div>
            </div>
        </div>

        <div class="rounded-2xl border border-gray-100 bg-white p-5 shadow-sm">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-sm font-medium text-gray-500">Pending Approval</p>
                    <h2 class="mt-2 text-3xl font-bold text-gray-900">
                        {{ number_format($pendingApprovals) }}
                    </h2>
                    <p class="mt-1 text-xs text-gray-400">Awaiting review</p>
                </div>
            </div>
        </div>

        <div class="rounded-2xl border border-gray-100 bg-white p-5 shadow-sm">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-sm font-medium text-gray-500">Approved Records</p>
                    <h2 class="mt-2 text-3xl font-bold text-gray-900">
                        {{ number_format($approvedRecords) }}
                    </h2>
                    <p class="mt-1 text-xs text-gray-400">Included in official reporting</p>
                </div>
            </div>
        </div>
    </div>

    {{-- FILTERS --}}
    <div class="rounded-2xl border border-gray-100 bg-white p-5 shadow-sm">
        <div class="mb-4 flex items-center gap-2">
            <h2 class="font-semibold text-gray-900">Evangelism Records</h2>
        </div>

        <form method="GET" action="{{ route('admin.evangelism.index') }}"
              class="grid grid-cols-1 gap-4 sm:grid-cols-2 lg:grid-cols-6">

            <div>
                <label class="mb-1.5 block text-xs font-semibold text-gray-600">Search</label>
                <input type="text" name="search"
                       value="{{ request('search') }}"
                       placeholder="Name or Person ID"
                       class="w-full rounded-xl border-gray-200 text-sm focus:border-green-500 focus:ring-green-500">
            </div>

            <div>
                <label class="mb-1.5 block text-xs font-semibold text-gray-600">Year</label>
                <select name="year"
                        class="w-full rounded-xl border-gray-200 text-sm focus:border-green-500 focus:ring-green-500">
                    <option value="">All Years</option>
                    @foreach(($years ?? []) as $year)
                        <option value="{{ $year }}" @selected(request('year') == $year)>
                            {{ $year }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div>
                <label class="mb-1.5 block text-xs font-semibold text-gray-600">Month</label>
                <select name="month"
                        class="w-full rounded-xl border-gray-200 text-sm focus:border-green-500 focus:ring-green-500">
                    <option value="">All Months</option>
                    @foreach(range(1, 12) as $month)
                        <option value="{{ $month }}" @selected(request('month') == $month)>
                            {{ \Carbon\Carbon::create()->month($month)->format('F') }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div>
                <label class="mb-1.5 block text-xs font-semibold text-gray-600">District</label>
                <select name="district_id"
                        class="w-full rounded-xl border-gray-200 text-sm focus:border-green-500 focus:ring-green-500">
                    <option value="">All Districts</option>
                    @foreach(($districts ?? []) as $district)
                        <option value="{{ $district->id }}"
                            @selected(request('district_id') == $district->id)>
                            {{ $district->name }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div>
                <label class="mb-1.5 block text-xs font-semibold text-gray-600">Campus</label>
                <select name="campus_id"
                        class="w-full rounded-xl border-gray-200 text-sm focus:border-green-500 focus:ring-green-500">
                    <option value="">All Campuses</option>
                    @foreach(($campuses ?? []) as $campus)
                        <option value="{{ $campus->id }}"
                            @selected(request('campus_id') == $campus->id)>
                            {{ $campus->name }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div>
                <label class="mb-1.5 block text-xs font-semibold text-gray-600">Approval Status</label>
                <select name="approval_status"
                        class="w-full rounded-xl border-gray-200 text-sm focus:border-green-500 focus:ring-green-500">
                    <option value="">All Statuses</option>
                    <option value="pending" @selected(request('approval_status') === 'pending')>Pending</option>
                    <option value="approved" @selected(request('approval_status') === 'approved')>Approved</option>
                    <option value="rejected" @selected(request('approval_status') === 'rejected')>Rejected</option>
                </select>
            </div>

            <div class="flex flex-wrap items-end gap-2 sm:col-span-2 lg:col-span-6">
                <button type="submit"
                        class="inline-flex items-center gap-2 rounded-xl bg-green-600 px-5 py-2.5 text-sm font-semibold text-white hover:bg-green-700">
                    Apply Filters
                </button>

                <a href="{{ route('admin.evangelism.index') }}"
                   class="inline-flex items-center gap-2 rounded-xl border border-gray-200 px-5 py-2.5 text-sm font-semibold text-gray-600 hover:bg-gray-50">
                    Reset
                </a>
            </div>
        </form>
    </div>

    {{-- RECORDS TABLE --}}
    <div class="overflow-hidden rounded-2xl border border-gray-100 bg-white shadow-sm">

        <div class="flex flex-col gap-3 border-b border-gray-100 p-5 sm:flex-row sm:items-center sm:justify-between">
            <div>
                <h2 class="font-semibold text-gray-900">Gospel-sharing Activities</h2>
                <p class="mt-1 text-xs text-gray-500">
                    Individual records of Gospel sharing and spiritual decisions.
                </p>
            </div>

            <span class="text-sm text-gray-500">
                {{ $records && method_exists($records, 'total') ? $records->total() : ($records ? $records->count() : 0) }}
                records
            </span>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full min-w-[1100px] text-left text-sm">
                <thead class="bg-gray-50 text-xs uppercase tracking-wider text-gray-500">
                    <tr>
                        <th class="px-5 py-4 font-semibold">Contact</th>
                        <th class="px-5 py-4 font-semibold">Person ID</th>
                        <th class="px-5 py-4 font-semibold">Date Reached</th>
                        <th class="px-5 py-4 font-semibold">Campus / District</th>
                        <th class="px-5 py-4 font-semibold">Evangelist</th>
                        <th class="px-5 py-4 font-semibold">Gospel Shared</th>
                        <th class="px-5 py-4 font-semibold">Accepted Jesus</th>
                        <th class="px-5 py-4 font-semibold">Approval</th>
                        <th class="px-5 py-4 text-right font-semibold">Actions</th>
                    </tr>
                </thead>

                <tbody class="divide-y divide-gray-100">
                    @forelse($records ?? [] as $record)
                        @php
                            $status = strtolower($record->approval_status ?? 'pending');
                            $statusClass = $approvalColors[$status] ?? 'bg-gray-100 text-gray-600';
                        @endphp

                        <tr class="transition hover:bg-green-100/60">
                            <td class="px-5 py-4">
                                <div class="font-semibold text-gray-900">
                                    {{ $record->name ?? $record->contact_name ?? 'Unnamed Contact' }}
                                </div>
                                <div class="mt-1 text-xs text-gray-400">
                                    {{ $record->phone ?? 'No phone number' }}
                                </div>
                            </td>

                            <td class="px-5 py-4 text-gray-600">
                                {{ $record->person_id ?? '—' }}
                            </td>

                            <td class="px-5 py-4 text-gray-600">
                                {{ $record->date_reached
                                    ? \Carbon\Carbon::parse($record->date_reached)->format('M d, Y')
                                    : '—' }}
                            </td>

                            <td class="px-5 py-4">
                                <div class="font-medium text-gray-700">
                                    {{ $record->campus ?? '—' }}
                                </div>
                                <div class="mt-1 text-xs text-gray-400">
                                    {{ $record->district ?? '—' }}
                                </div>
                            </td>

                            <td class="px-5 py-4 text-gray-600">
                                {{ $record->evangelist ?? '—' }}
                            </td>

                            <td class="px-5 py-4">
                                @if(($record->gospel_shared ?? false) === true || ($record->gospel_shared ?? null) === 'yes' || ($record->gospel_shared ?? null) == 1)
                                    <span class="inline-flex items-center gap-1 rounded-full bg-green-100 px-2.5 py-1 text-xs font-semibold text-green-700">
                                        <i class="fa-solid fa-check"></i> Yes
                                    </span>
                                @else
                                    <span class="text-xs text-gray-400">No</span>
                                @endif
                            </td>

                            <td class="px-5 py-4">
                                @if(($record->accepted_jesus ?? false) === true || ($record->accepted_jesus ?? null) === 'yes' || ($record->accepted_jesus ?? null) == 1)
                                    <span class="inline-flex items-center gap-1 rounded-full bg-emerald-100 px-2.5 py-1 text-xs font-semibold text-emerald-700">
                                        <i class="fa-solid fa-heart"></i> Yes
                                    </span>
                                @else
                                    <span class="text-xs text-gray-400">No</span>
                                @endif
                            </td>

                            <td class="px-5 py-4">
                                <span class="inline-flex rounded-full px-2.5 py-1 text-xs font-semibold {{ $statusClass }}">
                                    {{ ucfirst($status) }}
                                </span>
                            </td>

                            <td class="px-5 py-4">
                                <div class="flex items-center justify-end gap-2">
                                    @if(Route::has('admin.evangelism.show'))
                                        <a href="{{ route('admin.evangelism.show', $record->id) }}"
                                           title="View"
                                           class="flex h-8 w-8 items-center justify-center rounded-lg text-blue-600 hover:bg-blue-50">
                                            <i class="fa-solid fa-eye"></i>
                                        </a>
                                    @endif

                                    @if(Route::has('admin.evangelism.edit'))
                                        <a href="{{ route('admin.evangelism.edit', $record->id) }}"
                                           title="Edit"
                                           class="flex h-8 w-8 items-center justify-center rounded-lg text-green-600 hover:bg-green-50">
                                            <i class="fa-solid fa-pen"></i>
                                        </a>
                                    @endif

                                    @if(Route::has('admin.evangelism.destroy'))
                                        <form method="POST"
                                              action="{{ route('admin.evangelism.destroy', $record->id) }}"
                                              onsubmit="return confirm('Are you sure you want to delete this record?')">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit"
                                                    title="Delete"
                                                    class="flex h-8 w-8 items-center justify-center rounded-lg text-red-500 hover:bg-red-50">
                                                <i class="fa-solid fa-trash"></i>
                                            </button>
                                        </form>
                                    @endif
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="9" class="px-5 py-16 text-center">
                                <div class="mx-auto flex h-14 w-14 items-center justify-center rounded-2xl bg-green-100 text-green-700">
                                    <i class="fa-solid fa-hand-holding-heart text-2xl"></i>
                                </div>
                                <h3 class="mt-4 font-semibold text-gray-900">No evangelism records found</h3>
                                <p class="mt-1 text-sm text-gray-500">
                                    Start by adding your first Gospel-sharing activity.
                                </p>

                                @if(Route::has('admin.evangelism.create'))
                                    <a href="{{ route('admin.evangelism.create') }}"
                                       class="mt-4 inline-flex items-center gap-2 rounded-xl bg-green-600 px-4 py-2 text-sm font-semibold text-white hover:bg-green-700">
                                        <i class="fa-solid fa-plus"></i>
                                        Add Record
                                    </a>
                                @endif
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if($records && method_exists($records, 'links'))
            <div class="border-t border-gray-100 p-5">
                {{ $records->withQueryString()->links() }}
            </div>
        @endif
    </div>
</div>
@endsection
