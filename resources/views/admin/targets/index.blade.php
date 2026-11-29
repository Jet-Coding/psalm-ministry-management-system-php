@extends('layouts.admin')

@section('title', 'Targets')

@section('content')
@php
    $reportingYear = (int) request('year', now()->year);

    $months = [
        1 => 'January',
        2 => 'February',
        3 => 'March',
        4 => 'April',
        5 => 'May',
        6 => 'June',
        7 => 'July',
        8 => 'August',
        9 => 'September',
        10 => 'October',
        11 => 'November',
        12 => 'December',
    ];

    $indicators = [
        'evangelistic_contacts' => 'Evangelistic Contacts',
        'spiritual_interest' => 'Spiritual Interest',
        'enrolled' => 'Enrolled',
        'decision' => 'Decision',
        'graduates' => 'Graduates',
    ];

    $targets = $targets ?? [];
    $actuals = $actuals ?? [];
    $annualTargets = $annualTargets ?? [];

    $scopeType = request('scope_type', 'central');
    $selectedDistrict = request('district_id');
    $selectedCampus = request('campus_id');

    $formatTarget = function ($value) {
        return is_numeric($value) ? number_format((float) $value) : 'Not Set';
    };

    $getTarget = function ($month, $indicator) use ($targets) {
        return data_get($targets, $month . '.' . $indicator);
    };

    $getActual = function ($month, $indicator) use ($actuals) {
        return data_get($actuals, $month . '.' . $indicator);
    };

    $getAnnualTarget = function ($indicator) use ($annualTargets) {
        return data_get($annualTargets, $indicator);
    };

    $monthlyTargetTotal = [];
    $monthlyActualTotal = [];

    foreach ($indicators as $key => $label) {
        $targetSum = 0;
        $actualSum = 0;
        $hasAllTargets = true;
        $hasActual = false;

        foreach ($months as $month => $monthName) {
            $targetValue = $getTarget($month, $key);
            $actualValue = $getActual($month, $key);

            if ($targetValue === null || $targetValue === '') {
                $hasAllTargets = false;
            } else {
                $targetSum += (float) $targetValue;
            }

            if ($actualValue !== null && $actualValue !== '') {
                $actualSum += (float) $actualValue;
                $hasActual = true;
            }
        }

        $monthlyTargetTotal[$key] = $hasAllTargets ? $targetSum : null;
        $monthlyActualTotal[$key] = $hasActual ? $actualSum : null;
    }
@endphp

<div class="space-y-6">

    @if(session('success'))
        <div class="rounded-xl border border-green-200 bg-green-50 p-4 text-sm text-green-800">
            {{ session('success') }}
        </div>
    @endif

    @if(session('error'))
        <div class="rounded-xl border border-red-200 bg-red-50 p-4 text-sm text-red-800">
            {{ session('error') }}
        </div>
    @endif

    @if($errors->any())
        <div class="rounded-xl border border-red-200 bg-red-50 p-4 text-sm text-red-800">
            <ul class="list-disc pl-5">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    {{-- PAGE HEADER --}}
    <div class="flex flex-col gap-4 lg:flex-row lg:items-center lg:justify-between">
        <div>
            <div class="flex items-center gap-2 text-sm text-green-700">
                <span>PSALM</span>
                <i class="fa-solid fa-chevron-right text-xs"></i>
                <span>Targets</span>
            </div>

            <h1 class="mt-2 text-2xl font-bold text-green-700">
                Ministry Targets Management
            </h1>

            <p class="mt-1 text-sm text-gray-500">
                Set, monitor, and manage monthly and annual ministry targets.
            </p>
        </div>

        <div class="flex flex-wrap items-center gap-2">
            @if(Route::has('admin.targets.export'))
                <a href="{{ route('admin.targets.export', request()->query()) }}"
                   class="inline-flex items-center gap-2 rounded-xl border border-gray-200 bg-white px-4 py-2.5 text-sm font-semibold text-gray-700 hover:bg-gray-50">
                    <i class="fa-solid fa-file-export"></i>
                    Export
                </a>
            @endif
        </div>
    </div>

    {{-- FILTERS --}}
    <div class="rounded-2xl border border-gray-100 bg-white p-5 shadow-sm">
        <div class="mb-4 flex items-center gap-2">
            <i class="fa-solid fa-sliders text-green-700"></i>
            <h2 class="font-semibold text-gray-900">Target Configuration</h2>
        </div>

        <form method="GET" action="{{ route('admin.targets.index') }}"
              class="grid grid-cols-1 gap-4 sm:grid-cols-2 lg:grid-cols-4">

            <div>
                <label class="mb-1.5 block text-xs font-semibold text-gray-600">
                    Reporting Year
                </label>
                <select name="year"
                        class="w-full rounded-xl border-gray-200 text-sm focus:border-green-600 focus:ring-green-600">
                    @foreach(range(now()->year - 3, now()->year + 3) as $year)
                        <option value="{{ $year }}" @selected($reportingYear === $year)>
                            {{ $year }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div>
                <label class="mb-1.5 block text-xs font-semibold text-gray-600">
                    Target Scope
                </label>
                <select name="scope_type" id="scope_type"
                        class="w-full rounded-xl border-gray-200 text-sm focus:border-green-600 focus:ring-green-600">
                    <option value="central" @selected($scopeType === 'central')>Central / Ministry</option>
                    <option value="district" @selected($scopeType === 'district')>District</option>
                    <option value="campus" @selected($scopeType === 'campus')>Campus</option>
                </select>
            </div>

            <div>
                <label class="mb-1.5 block text-xs font-semibold text-gray-600">
                    District
                </label>
                <select name="district_id"
                        class="w-full rounded-xl border-gray-200 text-sm focus:border-green-600 focus:ring-green-600">
                    <option value="">Select District</option>
                    @foreach(($districts ?? []) as $district)
                        <option value="{{ $district->id }}"
                            @selected($selectedDistrict == $district->id)>
                            {{ $district->name ?? $district->district_name }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div>
                <label class="mb-1.5 block text-xs font-semibold text-gray-600">
                    Campus
                </label>
                <select name="campus_id"
                        class="w-full rounded-xl border-gray-200 text-sm focus:border-green-600 focus:ring-green-600">
                    <option value="">Select Campus</option>
                    @foreach(($campuses ?? []) as $campus)
                        <option value="{{ $campus->id }}"
                            @selected($selectedCampus == $campus->id)>
                            {{ $campus->name ?? $campus->campus_name }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div class="flex flex-wrap items-end gap-2 sm:col-span-2 lg:col-span-4">
                <button type="submit"
                        class="inline-flex items-center gap-2 rounded-xl bg-green-700 px-5 py-2.5 text-sm font-semibold text-white transition hover:bg-green-600 focus:outline-none focus:ring-2 focus:ring-green-600 focus:ring-offset-2">
                    Apply Filters
                </button>

                <a href="{{ route('admin.targets.index') }}"
                   class="inline-flex items-center gap-2 rounded-xl border border-green-200 px-5 py-2.5 text-sm font-semibold text-green-700 transition hover:bg-green-100">
                    Reset
                </a>
            </div>
        </form>
    </div>

    {{-- SUMMARY CARDS --}}
    <div class="grid grid-cols-1 gap-4 sm:grid-cols-2 xl:grid-cols-4">
        <div class="rounded-2xl border border-gray-100 bg-white p-5 shadow-sm">
            <p class="text-sm font-medium text-gray-500">Reporting Year</p>
            <h2 class="mt-2 text-3xl font-bold text-green-700">{{ $reportingYear }}</h2>
            <p class="mt-1 text-xs text-gray-400">Selected target year</p>
        </div>

        <div class="rounded-2xl border border-gray-100 bg-white p-5 shadow-sm">
            <p class="text-sm font-medium text-gray-500">Target Indicators</p>
            <h2 class="mt-2 text-3xl font-bold text-green-700">5</h2>
            <p class="mt-1 text-xs text-gray-400">Evangelism and discipleship</p>
        </div>

        <div class="rounded-2xl border border-gray-100 bg-white p-5 shadow-sm">
            <p class="text-sm font-medium text-gray-500">Monthly Target Periods</p>
            <h2 class="mt-2 text-3xl font-bold text-green-700">12</h2>
            <p class="mt-1 text-xs text-gray-400">January to December</p>
        </div>

        <div class="rounded-2xl border border-gray-100 bg-white p-5 shadow-sm">
            <p class="text-sm font-medium text-gray-500">Target Scope</p>
            <h2 class="mt-2 text-3xl font-bold text-green-700">
                {{ ucfirst($scopeType) }}
            </h2>
            <p class="mt-1 text-xs text-gray-400">Current configuration level</p>
        </div>
    </div>

    {{-- TARGET MANAGEMENT FORM --}}
    <div class="overflow-hidden rounded-2xl border border-gray-100 bg-white shadow-sm">

        <div class="flex flex-col gap-3 border-b border-gray-100 p-5 sm:flex-row sm:items-center sm:justify-between">
            <div>
                <h2 class="font-semibold text-green-700">Monthly Target Allocation</h2>
                <p class="mt-1 text-xs text-gray-500">
                    Configure the target for each ministry indicator and month.
                </p>
            </div>

            <span class="inline-flex w-fit items-center gap-2 rounded-full bg-green-50 px-3 py-1.5 text-xs font-semibold text-green-700">
                <i class="fa-solid fa-calendar-check"></i>
                {{ $reportingYear }} Target Plan
            </span>
        </div>

        @if(Route::has('admin.targets.store'))
            <form method="POST" action="{{ route('admin.targets.store') }}">
                @csrf

                <input type="hidden" name="year" value="{{ $reportingYear }}">
                <input type="hidden" name="scope_type" value="{{ $scopeType }}">
                <input type="hidden" name="district_id" value="{{ $selectedDistrict }}">
                <input type="hidden" name="campus_id" value="{{ $selectedCampus }}">

                <div class="overflow-x-auto">
                    <table class="w-full min-w-[1050px] text-left text-sm">
                        <thead class="bg-green-100/60 text-xs uppercase tracking-wider text-green-700">
                            <tr>
                                <th class="sticky left-0 z-10 bg-green-100/60 px-5 py-4 font-semibold text-green-700">
                                    Month
                                </th>
                                @foreach($indicators as $key => $label)
                                    <th class="px-4 py-4 font-semibold">{{ $label }}</th>
                                @endforeach
                            </tr>
                        </thead>

                        <tbody class="divide-y divide-gray-100">
                            @foreach($months as $monthNumber => $monthName)
                                <tr class="hover:bg-green-100/50">
                                    <td class="sticky left-0 bg-white px-5 py-4 font-semibold text-gray-800">
                                        {{ $monthName }}
                                    </td>

                                    @foreach($indicators as $key => $label)
                                        <td class="px-4 py-3">
                                            <input
                                                type="number"
                                                min="0"
                                                step="1"
                                                name="targets[{{ $monthNumber }}][{{ $key }}]"
                                                value="{{ old('targets.' . $monthNumber . '.' . $key, $getTarget($monthNumber, $key)) }}"
                                                placeholder="Not Set"
                                                aria-label="{{ $monthName }} {{ $label }} target"
                                                class="w-32 rounded-lg border-gray-200 text-sm focus:border-green-600 focus:ring-green-600"
                                            >
                                        </td>
                                    @endforeach
                                </tr>
                            @endforeach
                        </tbody>

                        <tfoot class="border-t-2 border-green-200 bg-green-100/60">
                            <tr>
                                <td class="sticky left-0 bg-green-100/60 px-5 py-4 font-bold text-green-700">
                                    Annual Total
                                </td>

                                @foreach($indicators as $key => $label)
                                    <td class="px-4 py-4 font-bold text-green-700">
                                        {{ $monthlyTargetTotal[$key] === null
                                            ? 'Not Set'
                                            : number_format($monthlyTargetTotal[$key]) }}
                                    </td>
                                @endforeach
                            </tr>
                        </tfoot>
                    </table>
                </div>

                <div class="flex flex-col gap-3 border-t border-gray-100 p-5 sm:flex-row sm:items-center sm:justify-between">
                    <p class="text-xs text-gray-500">
                        Leave a field empty if the target has not been configured.
                    </p>

                    <button type="submit"
                            class="inline-flex items-center justify-center gap-2 rounded-xl bg-green-700 px-5 py-3 text-sm font-semibold text-white transition hover:bg-green-600 focus:outline-none focus:ring-2 focus:ring-green-600 focus:ring-offset-2">
                        <i class="fa-solid fa-floppy-disk"></i>
                        Save Monthly Targets
                    </button>
                </div>
            </form>
        @else
            <div class="p-5">
                <div class="rounded-xl border border-amber-200 bg-amber-50 p-4 text-sm text-amber-800">
                    <i class="fa-solid fa-triangle-exclamation mr-2"></i>
                    Target-saving route is not yet configured. The table is ready for UI integration, but saving is not active.
                </div>

                <div class="overflow-x-auto">
                    <table class="mt-4 w-full min-w-[1050px] text-left text-sm">
                        <thead class="bg-gray-50 text-xs uppercase tracking-wider text-gray-500">
                            <tr>
                                <th class="px-5 py-4">Month</th>
                                @foreach($indicators as $label)
                                    <th class="px-4 py-4">{{ $label }}</th>
                                @endforeach
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-100">
                            @foreach($months as $monthNumber => $monthName)
                                <tr>
                                    <td class="px-5 py-4 font-semibold">{{ $monthName }}</td>
                                    @foreach($indicators as $key => $label)
                                        <td class="px-4 py-4 text-gray-500">
                                            {{ $formatTarget($getTarget($monthNumber, $key)) }}
                                        </td>
                                    @endforeach
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        @endif
    </div>

    {{-- ANNUAL TARGET CONFIGURATION --}}
    <div class="rounded-2xl border border-gray-100 bg-white p-5 shadow-sm">
        <div class="flex flex-col gap-2 sm:flex-row sm:items-center sm:justify-between">
            <div>
                <h2 class="font-semibold text-green-700">Annual Target Configuration</h2>
                <p class="mt-1 text-sm text-gray-500">
                    By default, annual targets are calculated from all 12 monthly targets.
                </p>
            </div>
            <span class="inline-flex w-fit rounded-full bg-blue-50 px-3 py-1.5 text-xs font-semibold text-blue-700">
                Optional Override
            </span>
        </div>

        <div class="mt-5 overflow-x-auto">
            <table class="w-full min-w-[700px] text-left text-sm">
                <thead class="bg-green-100/60 text-xs uppercase tracking-wider text-green-700">
                    <tr>
                        <th class="px-4 py-3">Indicator</th>
                        <th class="px-4 py-3">Monthly Sum</th>
                        <th class="px-4 py-3">Separate Annual Target</th>
                        <th class="px-4 py-3">Effective Annual Target</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-100">
                    @foreach($indicators as $key => $label)
                        @php
                            $annualOverride = $getAnnualTarget($key);
                            $effectiveAnnual = $annualOverride !== null && $annualOverride !== ''
                                ? $annualOverride
                                : $monthlyTargetTotal[$key];
                        @endphp

                        <tr>
                            <td class="px-4 py-4 font-semibold text-gray-800">{{ $label }}</td>
                            <td class="px-4 py-4 text-gray-600">
                                {{ $formatTarget($monthlyTargetTotal[$key]) }}
                            </td>
                            <td class="px-4 py-4">
                                {{ $formatTarget($annualOverride) }}
                            </td>
                            <td class="px-4 py-4 font-semibold text-green-700">
                                {{ $formatTarget($effectiveAnnual) }}
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>

        @if(Route::has('admin.targets.annual'))
            <form method="POST" action="{{ route('admin.targets.annual') }}"
                  class="mt-5 border-t border-gray-100 pt-5">
                @csrf

                <input type="hidden" name="year" value="{{ $reportingYear }}">
                <input type="hidden" name="scope_type" value="{{ $scopeType }}">
                <input type="hidden" name="district_id" value="{{ $selectedDistrict }}">
                <input type="hidden" name="campus_id" value="{{ $selectedCampus }}">

                <h3 class="mb-3 text-sm font-semibold text-gray-800">
                    Set Separate Annual Targets (Optional)
                </h3>

                <div class="grid grid-cols-1 gap-4 sm:grid-cols-2 lg:grid-cols-5">
                    @foreach($indicators as $key => $label)
                        <div>
                            <label class="mb-1.5 block text-xs font-semibold text-gray-600">
                                {{ $label }}
                            </label>
                            <input type="number" min="0" step="1"
                                   name="annual_targets[{{ $key }}]"
                                   value="{{ old('annual_targets.' . $key, $getAnnualTarget($key)) }}"
                                   placeholder="Use monthly sum"
                                   class="w-full rounded-xl border-gray-200 text-sm focus:border-green-600 focus:ring-green-600">
                        </div>
                    @endforeach
                </div>

                <div class="mt-4 flex justify-end">
                    <button type="submit"
                            class="inline-flex items-center gap-2 rounded-xl border border-green-700 px-5 py-2.5 text-sm font-semibold text-green-700 transition hover:bg-green-100 focus:outline-none focus:ring-2 focus:ring-green-600 focus:ring-offset-2">
                        <i class="fa-solid fa-save"></i>
                        Save Annual Overrides
                    </button>
                </div>
            </form>
        @endif
    </div>

    {{-- TARGET RULES --}}
    <div class="rounded-2xl border border-green-100 bg-green-50/60 p-5">
        <div class="flex items-start gap-3">
            <div class="flex h-10 w-10 shrink-0 items-center justify-center rounded-xl bg-green-100 text-green-700">
                <i class="fa-solid fa-circle-info"></i>
            </div>

            <div>
                <h3 class="font-semibold text-green-900">Target Management Rules</h3>
                <ul class="mt-2 list-disc space-y-1 pl-5 text-sm leading-6 text-green-800">
                    <li>Targets are configured separately for Central, District, and Campus scopes.</li>
                    <li>Each reporting year can have targets for all 12 months.</li>
                    <li>Annual target defaults to the sum of monthly targets unless overridden.</li>
                    <li>Unconfigured targets must display as Not Set.</li>
                    <li>Changing a target must not rewrite historical actual ministry results.</li>
                    <li>Duplicate targets for the same scope, year, month, and indicator must be prevented.</li>
                    <li>District actuals must not double-count campus actuals.</li>
                </ul>
            </div>
        </div>
    </div>

</div>
@endsection
