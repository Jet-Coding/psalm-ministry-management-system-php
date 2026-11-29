
@extends('layouts.admin')

@section('title', 'District')

@section('content')
@php
    $districtList = $districts ?? collect();

    $totalDistricts = $stats['total_districts'] ?? $districtList->count();
    $totalCampuses = $stats['total_campuses'] ?? 0;
    $activeDistricts = $stats['active_districts'] ?? 0;
    $districtsWithCampuses = $stats['districts_with_campuses'] ?? 0;

    $canCreate = \Illuminate\Support\Facades\Route::has('admin.districts.create');
    $canStore = \Illuminate\Support\Facades\Route::has('admin.districts.store');
    $canEdit = \Illuminate\Support\Facades\Route::has('admin.districts.edit');
    $canShow = \Illuminate\Support\Facades\Route::has('admin.districts.show');
    $canUpdate = \Illuminate\Support\Facades\Route::has('admin.districts.update');
    $canDelete = \Illuminate\Support\Facades\Route::has('admin.districts.destroy');
@endphp

<div class="space-y-6">

    {{-- PAGE HEADER --}}
    <div class="flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
        <div>
            <div class="mb-2 flex items-center gap-2 text-sm text-gray-500">
                <i class="fa-solid fa-house"></i>
                <span>Administration</span>
                <i class="fa-solid fa-chevron-right text-xs"></i>
                <span class="font-medium text-green-700">Districts</span>
            </div>

            <h1 class="text-2xl font-bold tracking-tight text-gray-900">
                District Management
            </h1>

            <p class="mt-1 text-sm text-gray-500">
                Manage PSALM districts, their campuses, and ministry performance.
            </p>
        </div>

        @if($canCreate)
            <a href="{{ route('admin.districts.create') }}"
               class="inline-flex items-center justify-center gap-2 rounded-xl bg-green-600 px-5 py-3 text-sm font-semibold text-white shadow-sm transition hover:bg-green-700">
                <i class="fa-solid fa-plus"></i>
                Add District
            </a>
        @elseif($canStore)
            <button type="button"
                    onclick="document.getElementById('districtCreateModal').classList.remove('hidden')"
                    class="inline-flex items-center justify-center gap-2 rounded-xl bg-green-600 px-5 py-3 text-sm font-semibold text-white shadow-sm hover:bg-green-700">
                <i class="fa-solid fa-plus"></i>
                Add District
            </button>
        @endif
    </div>

    {{-- ALERTS --}}
    @if(session('success'))
        <div class="flex items-center gap-3 rounded-xl border border-green-200 bg-green-50 p-4 text-sm text-green-800">
            <i class="fa-solid fa-circle-check text-lg"></i>
            {{ session('success') }}
        </div>
    @endif

    @if(session('error'))
        <div class="flex items-center gap-3 rounded-xl border border-red-200 bg-red-50 p-4 text-sm text-red-700">
            <i class="fa-solid fa-circle-exclamation text-lg"></i>
            {{ session('error') }}
        </div>
    @endif

    @if($errors->any())
        <div class="rounded-xl border border-red-200 bg-red-50 p-4 text-sm text-red-700">
            <p class="mb-2 font-semibold">Please check the following:</p>
            <ul class="list-inside list-disc space-y-1">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    {{-- SUMMARY CARDS --}}
    <div class="grid grid-cols-1 gap-4 sm:grid-cols-2 xl:grid-cols-4">

        <div class="rounded-2xl border border-gray-100 bg-white p-5 shadow-sm">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-sm font-medium text-gray-500">Total Districts</p>
                    <h2 class="mt-2 text-3xl font-bold text-gray-900">
                        {{ number_format($totalDistricts) }}
                    </h2>
                    <p class="mt-1 text-xs text-gray-400">Registered ministry districts</p>
                </div>
            </div>
        </div>

        <div class="rounded-2xl border border-gray-100 bg-white p-5 shadow-sm">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-sm font-medium text-gray-500">Total Campuses</p>
                    <h2 class="mt-2 text-3xl font-bold text-gray-900">
                        {{ number_format($totalCampuses) }}
                    </h2>
                    <p class="mt-1 text-xs text-gray-400">Across all districts</p>
                </div>
            </div>
        </div>

        <div class="rounded-2xl border border-gray-100 bg-white p-5 shadow-sm">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-sm font-medium text-gray-500">Active Districts</p>
                    <h2 class="mt-2 text-3xl font-bold text-gray-900">
                        {{ number_format($activeDistricts) }}
                    </h2>
                    <p class="mt-1 text-xs text-gray-400">Currently active</p>
                </div>
            </div>
        </div>

        <div class="rounded-2xl border border-gray-100 bg-white p-5 shadow-sm">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-sm font-medium text-gray-500">With Campuses</p>
                    <h2 class="mt-2 text-3xl font-bold text-gray-900">
                        {{ number_format($districtsWithCampuses) }}
                    </h2>
                    <p class="mt-1 text-xs text-gray-400">Districts with assigned campuses</p>
                </div>
            </div>
        </div>

    </div>

    {{-- FILTERS --}}
    <div class="rounded-2xl border border-gray-100 bg-white p-5 shadow-sm">
        <div class="mb-4 flex items-center gap-2">
            <i class="fa-solid fa-filter text-green-600"></i>
            <h2 class="font-semibold text-gray-900">Search and Filters</h2>
        </div>

        <form method="GET"
              action="{{ \Illuminate\Support\Facades\Route::has('admin.districts.index') ? route('admin.districts.index') : url()->current() }}"
              class="grid grid-cols-1 gap-4 sm:grid-cols-2 lg:grid-cols-4">

            <div>
                <label class="mb-1.5 block text-xs font-semibold text-gray-600">
                    Search District
                </label>
                <div class="relative">
                    <i class="fa-solid fa-magnifying-glass absolute left-3 top-3.5 text-gray-400"></i>
                    <input type="text"
                           name="search"
                           value="{{ request('search') }}"
                           placeholder="District name or code"
                           class="w-full rounded-xl border-gray-200 py-2.5 pl-9 text-sm focus:border-green-500 focus:ring-green-500">
                </div>
            </div>

            <div>
                <label class="mb-1.5 block text-xs font-semibold text-gray-600">
                    Campus Availability
                </label>
                <select name="campus_status"
                        class="w-full rounded-xl border-gray-200 py-2.5 text-sm focus:border-green-500 focus:ring-green-500">
                    <option value="">All Districts</option>
                    <option value="with_campuses" @selected(request('campus_status') === 'with_campuses')>
                        With Campuses
                    </option>
                    <option value="without_campuses" @selected(request('campus_status') === 'without_campuses')>
                        Without Campuses
                    </option>
                </select>
            </div>

            <div>
                <label class="mb-1.5 block text-xs font-semibold text-gray-600">
                    Status
                </label>
                <select name="status"
                        class="w-full rounded-xl border-gray-200 py-2.5 text-sm focus:border-green-500 focus:ring-green-500">
                    <option value="">All Statuses</option>
                    <option value="active" @selected(request('status') === 'active')>Active</option>
                    <option value="inactive" @selected(request('status') === 'inactive')>Inactive</option>
                </select>
            </div>

            <div class="flex items-end gap-2">
                <button type="submit"
                        class="inline-flex flex-1 items-center justify-center gap-2 rounded-xl bg-green-600 px-4 py-2.5 text-sm font-semibold text-white hover:bg-green-700">
                    Apply
                </button>

                <a href="{{ \Illuminate\Support\Facades\Route::has('admin.districts.index') ? route('admin.districts.index') : url()->current() }}"
                   class="inline-flex items-center justify-center rounded-xl border border-gray-200 px-4 py-2.5 text-sm font-semibold text-gray-600 hover:bg-gray-50">
                    Reset
                </a>
            </div>
        </form>
    </div>

    {{-- DISTRICT TABLE --}}
    <div class="overflow-hidden rounded-2xl border border-gray-100 bg-white shadow-sm">

        <div class="flex flex-col gap-2 border-b border-gray-100 p-5 sm:flex-row sm:items-center sm:justify-between">
            <div>
                <h2 class="font-semibold text-gray-900">Registered Districts</h2>
                <p class="mt-1 text-xs text-gray-500">
                    District directory and campus assignments.
                </p>
            </div>

            <span class="text-sm text-gray-500">
                {{ method_exists($districtList, 'total') ? $districtList->total() : $districtList->count() }}
                records
            </span>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full min-w-[900px] text-left text-sm">
                <thead class="bg-gray-50 text-xs uppercase tracking-wider text-gray-500">
                    <tr>
                        <th class="px-5 py-4 font-semibold">District</th>
                        <th class="px-5 py-4 font-semibold">District Code</th>
                        <th class="px-5 py-4 font-semibold">Campuses</th>
                        <th class="px-5 py-4 font-semibold">District Leader</th>
                        <th class="px-5 py-4 font-semibold">Status</th>
                        <th class="px-5 py-4 text-right font-semibold">Actions</th>
                    </tr>
                </thead>

                <tbody class="divide-y divide-gray-100">
                    @forelse($districtList as $district)
                        @php
                            $campusCount = $district->campuses_count
                                ?? (isset($district->campuses) ? $district->campuses->count() : 0);

                            $leaderName = $district->leader_name
                                ?? ($district->leader->name ?? null);

                            $isActive = ($district->status ?? 'active') === 'active';
                        @endphp

                        <tr class="transition hover:bg-green-50/40">
                            <td class="px-5 py-4">
                                <div class="flex items-center gap-3">
                                    <div class="flex h-10 w-10 shrink-0 items-center justify-center rounded-xl bg-green-50 text-green-700">
                                        <i class="fa-solid fa-map-location-dot"></i>
                                    </div>
                                    <div>
                                        <p class="font-semibold text-gray-900">
                                            {{ $district->district_name ?? 'Unnamed District' }}
                                        </p>
                                        <p class="mt-0.5 text-xs text-gray-400">
                                            ID: {{ $district->id }}
                                        </p>
                                    </div>
                                </div>
                            </td>

                            <td class="px-5 py-4">
                                <span class="rounded-lg bg-gray-100 px-2.5 py-1 font-mono text-xs text-gray-700">
                                    {{ $district->location ?? '—' }}
                                </span>
                            </td>

                            <td class="px-5 py-4">
                                <span class="font-semibold text-gray-900">
                                    {{ number_format($campusCount) }}
                                </span>
                                <span class="text-xs text-gray-400">campuses</span>
                            </td>

                            <td class="px-5 py-4">
                                @if($leaderName)
                                    <div class="flex items-center gap-2">
                                        <div class="flex h-8 w-8 items-center justify-center rounded-full bg-blue-50 text-xs font-bold text-blue-700">
                                            {{ strtoupper(substr($leaderName, 0, 1)) }}
                                        </div>
                                        <span class="text-gray-700">{{ $leaderName }}</span>
                                    </div>
                                @else
                                    <span class="text-gray-400">Not assigned</span>
                                @endif
                            </td>

                            <td class="px-5 py-4">
                                @if($isActive)
                                    <span class="inline-flex items-center gap-1.5 rounded-full bg-green-50 px-3 py-1 text-xs font-semibold text-green-700">
                                        <span class="h-1.5 w-1.5 rounded-full bg-green-500"></span>
                                        Active
                                    </span>
                                @else
                                    <span class="inline-flex items-center gap-1.5 rounded-full bg-gray-100 px-3 py-1 text-xs font-semibold text-gray-600">
                                        <span class="h-1.5 w-1.5 rounded-full bg-gray-400"></span>
                                        Inactive
                                    </span>
                                @endif
                            </td>

                            <td class="px-5 py-4">
                                <div class="flex items-center justify-end gap-2">

                                    @if($canShow)
                                        <a href="{{ route('admin.districts.show', $district->id) }}"
                                           title="View District"
                                           class="flex h-9 w-9 items-center justify-center rounded-lg border border-gray-200 text-gray-600 hover:border-green-200 hover:bg-green-50 hover:text-green-700">
                                            <i class="fa-solid fa-eye"></i>
                                        </a>
                                    @endif

                                    @if($canEdit)
                                        <a href="{{ route('admin.districts.edit', $district->id) }}"
                                           title="Edit District"
                                           class="flex h-9 w-9 items-center justify-center rounded-lg border border-gray-200 text-gray-600 hover:border-blue-200 hover:bg-blue-50 hover:text-blue-700">
                                            <i class="fa-solid fa-pen"></i>
                                        </a>
                                    @endif

                                    @if($canDelete)
                                        <form method="POST"
                                              action="{{ route('admin.districts.destroy', $district->id) }}"
                                              onsubmit="return confirm('Are you sure you want to deactivate or delete this district? Check its campus assignments and historical records first.')">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit"
                                                    title="Delete District"
                                                    class="flex h-9 w-9 items-center justify-center rounded-lg border border-gray-200 text-red-500 hover:border-red-200 hover:bg-red-50">
                                                <i class="fa-solid fa-trash"></i>
                                            </button>
                                        </form>
                                    @endif

                                    @if(!$canShow && !$canEdit && !$canDelete)
                                        <span class="text-xs text-gray-400">No actions available</span>
                                    @endif

                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="px-5 py-16 text-center">
                                <div class="mx-auto mb-3 flex h-14 w-14 items-center justify-center rounded-2xl bg-gray-50 text-gray-400">
                                    <i class="fa-solid fa-map-location-dot text-2xl"></i>
                                </div>
                                <h3 class="font-semibold text-gray-800">No districts found</h3>
                                <p class="mt-1 text-sm text-gray-500">
                                    Add a district or adjust your search filters.
                                </p>

                                @if($canCreate)
                                    <a href="{{ route('admin.districts.create') }}"
                                       class="mt-4 inline-flex items-center gap-2 text-sm font-semibold text-green-700 hover:text-green-800">
                                        <i class="fa-solid fa-plus"></i>
                                        Add your first district
                                    </a>
                                @endif
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if(method_exists($districtList, 'links'))
            <div class="border-t border-gray-100 px-5 py-4">
                {{ $districtList->withQueryString()->links() }}
            </div>
        @endif
    </div>

    {{-- DISTRICT PERFORMANCE OVERVIEW --}}
    <div class="rounded-2xl border border-gray-100 bg-white p-5 shadow-sm">
        <div class="mb-5">
            <h2 class="font-semibold text-gray-900">District Ministry Performance</h2>
            <p class="mt-1 text-xs text-gray-500">
                Compare district-level ministry indicators using approved records.
            </p>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full min-w-[750px] text-left text-sm">
                <thead class="bg-gray-50 text-xs uppercase text-gray-500">
                    <tr>
                        <th class="rounded-l-lg px-4 py-3 font-semibold">District</th>
                        <th class="px-4 py-3 font-semibold">Evangelistic Contacts</th>
                        <th class="px-4 py-3 font-semibold">Spiritual Interest</th>
                        <th class="px-4 py-3 font-semibold">CCL Enrolled</th>
                        <th class="rounded-r-lg px-4 py-3 font-semibold">Graduates</th>
                    </tr>
                </thead>

                <tbody class="divide-y divide-gray-100">
                    @forelse(($districtPerformance ?? []) as $performance)
                        <tr>
                            <td class="px-4 py-3 font-medium text-gray-900">
                                {{ $performance->district_name ?? '—' }}
                            </td>
                            <td class="px-4 py-3 text-gray-700">
                                {{ number_format($performance->evangelistic_contacts ?? 0) }}
                            </td>
                            <td class="px-4 py-3 text-gray-700">
                                {{ number_format($performance->spiritual_interest ?? 0) }}
                            </td>
                            <td class="px-4 py-3 text-gray-700">
                                {{ number_format($performance->enrolled ?? 0) }}
                            </td>
                            <td class="px-4 py-3 text-gray-700">
                                {{ number_format($performance->graduates ?? 0) }}
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="px-4 py-10 text-center text-sm text-gray-400">
                                District performance data is not available yet.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <p class="mt-4 text-xs text-gray-400">
            Performance figures should come from approved evangelism records and verified CCL milestones.
        </p>
    </div>

</div>

{{-- OPTIONAL CREATE MODAL --}}
@if($canStore && !$canCreate)
    <div id="districtCreateModal"
        class="fixed inset-0 z-50 hidden items-center justify-center overflow-y-auto bg-gray-900/50 p-4">

        <label>District Name *</label>
    <input type="text" name="district_name"
        value="{{ old('district_name') }}" required>

    <label>Location</label>
    <input type="text" name="location"
        value="{{ old('location') }}">

    <label>Status</label>
    <select name="status">
        <option value="active">Active</option>
        <option value="inactive">Inactive</option>
    </select>
    </div>
@endif

@endsection
