@extends('layouts.admin')

@section('title', 'Discipleship')

@section('content')
@php
    $records = $disciples;
    $totalDisciples = $records->total();
@endphp

<div class="space-y-6">

    {{-- PAGE HEADER --}}
    <div class="flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
        <div>
            <div class="flex items-center gap-2 text-sm text-green-700">
                <span>PSALM</span>
                <i class="fa-solid fa-chevron-right text-xs"></i>
                <span>Discipleship</span>
            </div>

            <h1 class="mt-2 text-2xl font-bold text-green-700">
                Discipleship Management
            </h1>

            <p class="mt-1 text-sm text-gray-500">
                Manage disciple records and monitor their information.
            </p>
        </div>

        <a href="{{ route('admin.discipleship.create') }}"
           class="inline-flex items-center justify-center gap-2 rounded-xl bg-green-600 px-5 py-3 text-sm font-semibold text-white shadow-sm transition hover:bg-green-700">
            <i class="fa-solid fa-user-plus"></i>
            New Disciple
        </a>
    </div>

    {{-- SUCCESS MESSAGE --}}
    @if(session('success'))
        <div class="flex items-center gap-3 rounded-xl border border-green-200 bg-green-50 p-4 text-sm text-green-800">
            <i class="fa-solid fa-circle-check text-lg"></i>
            <span>{{ session('success') }}</span>
        </div>
    @endif

    {{-- ERROR MESSAGE --}}
    @if(session('error'))
        <div class="flex items-center gap-3 rounded-xl border border-red-200 bg-red-50 p-4 text-sm text-red-800">
            <i class="fa-solid fa-circle-exclamation text-lg"></i>
            <span>{{ session('error') }}</span>
        </div>
    @endif

    {{-- SUMMARY --}}
    <div class="grid grid-cols-1 gap-4 sm:grid-cols-2">
        <div class="rounded-2xl border border-gray-100 bg-white p-5 shadow-sm">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-sm font-medium text-gray-500">
                        Total Disciples
                    </p>
                    <h2 class="mt-2 text-3xl font-bold text-gray-900">
                        {{ number_format($totalDisciples) }}
                    </h2>
                    <p class="mt-1 text-xs text-gray-400">
                        Registered disciple records
                    </p>
                </div>
            </div>
        </div>

        <div class="rounded-2xl border border-gray-100 bg-white p-5 shadow-sm">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-sm font-medium text-gray-500">
                        Displayed on This Page
                    </p>
                    <h2 class="mt-2 text-3xl font-bold text-gray-900">
                        {{ $records->count() }}
                    </h2>
                    <p class="mt-1 text-xs text-gray-400">
                        Current page records
                    </p>
                </div>
            </div>
        </div>
    </div>

    {{-- SEARCH --}}
    <div class="rounded-2xl border border-gray-100 bg-white p-5 shadow-sm">
        <div class="mb-4 flex items-center gap-2">
            <h2 class="font-semibold text-gray-900">
                Search Disciples
            </h2>
        </div>

        <form method="GET"
              action="{{ route('admin.discipleship.index') }}"
              class="flex flex-col gap-3 sm:flex-row">

            <div class="relative flex-1">
                <i class="fa-solid fa-magnifying-glass absolute left-4 top-1/2 -translate-y-1/2 text-gray-400"></i>

                <input
                    type="text"
                    name="search"
                    value="{{ request('search') }}"
                    placeholder="Search name, email, phone, or campus..."
                    class="w-full rounded-xl border-gray-200 py-3 pl-11 pr-4 text-sm focus:border-green-600 focus:ring-green-600"
                >
            </div>

            <button type="submit"
                    class="inline-flex items-center justify-center gap-2 rounded-xl bg-green-600 px-5 py-3 text-sm font-semibold text-white hover:bg-green-700">
                Search
            </button>

            @if(request()->filled('search'))
                <a href="{{ route('admin.discipleship.index') }}"
                   class="inline-flex items-center justify-center gap-2 rounded-xl border border-gray-200 px-5 py-3 text-sm font-semibold text-gray-600 hover:bg-gray-50">
                    <i class="fa-solid fa-rotate-left"></i>
                    Reset
                </a>
            @endif
        </form>
    </div>

    {{-- DISCIPLES TABLE --}}
    <div class="overflow-hidden rounded-2xl border border-gray-100 bg-white shadow-sm">

        <div class="flex flex-col gap-2 border-b border-gray-100 p-5 sm:flex-row sm:items-center sm:justify-between">
            <div>
                <h2 class="font-semibold text-gray-900">
                    Disciples List
                </h2>
                <p class="mt-1 text-xs text-gray-500">
                    View and manage registered disciples.
                </p>
            </div>

            <span class="text-sm text-gray-500">
                {{ number_format($totalDisciples) }} total records
            </span>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full min-w-[850px] text-left text-sm">

                <thead class="bg-green-100/60 text-xs uppercase tracking-wider text-green-700">
                    <tr>
                        <th class="px-5 py-4 font-semibold">#</th>
                        <th class="px-5 py-4 font-semibold">Disciple</th>
                        <th class="px-5 py-4 font-semibold">Phone</th>
                        <th class="px-5 py-4 font-semibold">Campus</th>
                        <th class="px-5 py-4 font-semibold">Address</th>
                        <th class="px-5 py-4 text-right font-semibold">Actions</th>
                    </tr>
                </thead>

                <tbody class="divide-y divide-gray-100">

                    @forelse($records as $disciple)
                        <tr class="transition hover:bg-green-100/50">

                            <td class="px-5 py-4 text-gray-400">
                                {{ $records instanceof \Illuminate\Pagination\AbstractPaginator
                                    ? $records->firstItem() + $loop->index
                                    : $loop->iteration }}
                            </td>

                            {{-- DISCIPLE INFORMATION --}}
                            <td class="px-5 py-4">
                                <div class="flex items-center gap-3">
                                    <div class="flex h-10 w-10 shrink-0 items-center justify-center rounded-xl bg-green-100 font-bold text-green-700">
                                        {{ strtoupper(substr($disciple->name ?? 'D', 0, 1)) }}
                                    </div>

                                    <div>
                                        <p class="font-semibold text-gray-900">
                                            {{ $disciple->name }}
                                        </p>
                                        <p class="mt-1 text-xs text-gray-400">
                                            {{ $disciple->email }}
                                        </p>
                                    </div>
                                </div>
                            </td>

                            {{-- PHONE --}}
                            <td class="px-5 py-4 text-gray-600">
                                {{ $disciple->phone ?: '—' }}
                            </td>

                            {{-- CAMPUS --}}
                            <td class="px-5 py-4">
                                <span class="inline-flex items-center gap-2 text-gray-700">
                                    <i class="fa-solid fa-building-columns text-gray-400"></i>
                                    {{ $disciple->campus ?: 'Not assigned' }}
                                </span>
                            </td>

                            {{-- ADDRESS --}}
                            <td class="px-5 py-4 text-gray-600">
                                <span class="block max-w-xs truncate"
                                      title="{{ $disciple->address }}">
                                    {{ $disciple->address ?: '—' }}
                                </span>
                            </td>

                            {{-- ACTIONS --}}
                            <td class="px-5 py-4">
                                <div class="flex items-center justify-end gap-2">

                                    <a href="{{ route('admin.discipleship.ccl-sessions.index', $disciple) }}"
                                    class="font-medium text-green-700 transition hover:text-emerald-500">
                                        <i class="fa-solid fa-book-open mr-1"></i>
                                        CCL Sessions
                                    </a>
                                    
                                    <a href="{{ route('admin.discipleship.show', $disciple) }}"
                                    class="px-3 py-1.5 text-sm bg-green-100 text-green-700 rounded-lg hover:bg-green-200">
                                        View Profile
                                    </a>

                                    <a href="{{ route('admin.discipleship.edit', $disciple->id) }}"
                                       title="Edit Disciple"
                                       class="flex h-9 w-9 items-center justify-center rounded-lg text-green-700 transition hover:bg-green-100">
                                        <i class="fa-solid fa-pen"></i>
                                    </a>

                                    <form
                                        action="{{ route('admin.discipleship.destroy', $disciple->id) }}"
                                        method="POST"
                                        onsubmit="return confirm('Are you sure you want to delete this disciple record?')"
                                    >
                                        @csrf
                                        @method('DELETE')

                                        <button type="submit"
                                                title="Delete Disciple"
                                                class="flex h-9 w-9 items-center justify-center rounded-lg text-red-500 transition hover:bg-red-50">
                                            <i class="fa-solid fa-trash"></i>
                                        </button>
                                    </form>

                                </div>
                            </td>

                        </tr>
                    @empty

                        <tr>
                            <td colspan="6" class="px-5 py-16 text-center">

                                <div class="mx-auto flex h-16 w-16 items-center justify-center rounded-2xl bg-green-100 text-green-700">
                                    <i class="fa-solid fa-people-group text-2xl"></i>
                                </div>

                                <h3 class="mt-4 font-semibold text-gray-900">
                                    No disciples found
                                </h3>

                                <p class="mt-1 text-sm text-gray-500">
                                    @if(request()->filled('search'))
                                        No records matched your search. Try another keyword.
                                    @else
                                        There are currently no registered disciples.
                                    @endif
                                </p>

                                @if(!request()->filled('search'))
                                    <a href="{{ route('admin.discipleship.create') }}"
                                       class="mt-5 inline-flex items-center gap-2 rounded-xl bg-green-600 px-4 py-2.5 text-sm font-semibold text-white hover:bg-green-700">
                                        <i class="fa-solid fa-plus"></i>
                                        Add First Disciple
                                    </a>
                                @endif

                            </td>
                        </tr>

                    @endforelse

                </tbody>
            </table>
        </div>

        {{-- PAGINATION --}}
        @if($records instanceof \Illuminate\Pagination\AbstractPaginator && $records->hasPages())
            <div class="border-t border-gray-100 p-5">
                {{ $records->withQueryString()->links() }}
            </div>
        @endif

    </div>

</div>
@endsection
