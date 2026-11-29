
@extends('layouts.admin')

@section('title', 'Settings')

@section('content')
@php
    $settings = $settings ?? [];

    $setting = function ($key, $default = '') use ($settings) {
        return old($key, data_get($settings, $key, $default));
    };

    $canUpdate = \Illuminate\Support\Facades\Route::has('admin.settings.update');
    $settingsAction = $canUpdate
        ? route('admin.settings.update')
        : url()->current();
@endphp

<div class="space-y-6">

    {{-- HEADER --}}
    <div>
        <div class="mb-2 flex items-center gap-2 text-sm text-gray-500">
            <i class="fa-solid fa-house"></i>
            <span>Administration</span>
            <i class="fa-solid fa-chevron-right text-xs"></i>
            <span class="font-medium text-green-700">Settings</span>
        </div>

        <h1 class="text-2xl font-bold text-gray-900">System Settings</h1>
        <p class="mt-1 text-sm text-gray-500">
            Configure ministry information, reporting rules, workflow, and system preferences.
        </p>
    </div>

    {{-- NOTIFICATIONS --}}
    @if(session('success'))
        <div class="flex items-center gap-3 rounded-xl border border-green-200 bg-green-50 p-4 text-sm text-green-800">
            <i class="fa-solid fa-circle-check text-lg"></i>
            {{ session('success') }}
        </div>
    @endif

    @if(session('error'))
        <div class="rounded-xl border border-red-200 bg-red-50 p-4 text-sm text-red-700">
            {{ session('error') }}
        </div>
    @endif

    @if($errors->any())
        <div class="rounded-xl border border-red-200 bg-red-50 p-4 text-sm text-red-700">
            <p class="mb-2 font-semibold">Please correct the following:</p>
            <ul class="list-inside list-disc space-y-1">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    {{-- SETTINGS NAVIGATION --}}
    <div class="overflow-x-auto rounded-2xl border border-gray-100 bg-white p-2 shadow-sm">
        <nav class="flex min-w-max gap-2" aria-label="Settings sections">
            <a href="#general" class="rounded-xl bg-green-50 px-4 py-2.5 text-sm font-semibold text-green-700">
                <i class="fa-solid fa-building mr-2"></i>General
            </a>
            <a href="#reporting" class="rounded-xl px-4 py-2.5 text-sm font-medium text-gray-600 hover:bg-gray-50">
                <i class="fa-solid fa-chart-column mr-2"></i>Reporting
            </a>
            <a href="#followup" class="rounded-xl px-4 py-2.5 text-sm font-medium text-gray-600 hover:bg-gray-50">
                <i class="fa-solid fa-bell mr-2"></i>Follow-up
            </a>
            <a href="#workflow" class="rounded-xl px-4 py-2.5 text-sm font-medium text-gray-600 hover:bg-gray-50">
                <i class="fa-solid fa-list-check mr-2"></i>Workflow
            </a>
            <a href="#definitions" class="rounded-xl px-4 py-2.5 text-sm font-medium text-gray-600 hover:bg-gray-50">
                <i class="fa-solid fa-book-open mr-2"></i>Definitions
            </a>
            <a href="#security" class="rounded-xl px-4 py-2.5 text-sm font-medium text-gray-600 hover:bg-gray-50">
                <i class="fa-solid fa-shield-halved mr-2"></i>Security
            </a>
        </nav>
    </div>

    <form method="POST" action="{{ $settingsAction }}">
        @csrf

        @if($canUpdate)
            @method('PUT')
        @endif

        {{-- GENERAL SETTINGS --}}
        <section id="general" class="mb-6 scroll-mt-6 rounded-2xl border border-gray-100 bg-white shadow-sm">
            <div class="flex items-center gap-3 border-b border-gray-100 p-5">
                <div class="flex h-11 w-11 items-center justify-center rounded-xl bg-green-50 text-green-700">
                    <i class="fa-solid fa-building text-lg"></i>
                </div>
                <div>
                    <h2 class="font-bold text-gray-900">General Ministry Information</h2>
                    <p class="text-xs text-gray-500">Basic identity and contact information of PSALM.</p>
                </div>
            </div>

            <div class="grid grid-cols-1 gap-5 p-5 md:grid-cols-2">

                <div class="md:col-span-2">
                    <label class="mb-1.5 block text-sm font-semibold text-gray-700">
                        Ministry Name
                    </label>
                    <input type="text"
                           name="ministry_name"
                           value="{{ $setting('ministry_name', 'Philippine Student Alliance Lay Movement (PSALM)') }}"
                           class="w-full rounded-xl border-gray-200 text-sm focus:border-green-500 focus:ring-green-500">
                </div>

                <div>
                    <label class="mb-1.5 block text-sm font-semibold text-gray-700">
                        System Name
                    </label>
                    <input type="text"
                           name="system_name"
                           value="{{ $setting('system_name', 'PSALM Ministry Reporting System') }}"
                           class="w-full rounded-xl border-gray-200 text-sm focus:border-green-500 focus:ring-green-500">
                </div>

                <div>
                    <label class="mb-1.5 block text-sm font-semibold text-gray-700">
                        Ministry Tagline
                    </label>
                    <input type="text"
                           name="tagline"
                           value="{{ $setting('tagline', 'Reach the Campus, Transform the World.') }}"
                           class="w-full rounded-xl border-gray-200 text-sm focus:border-green-500 focus:ring-green-500">
                </div>

                <div>
                    <label class="mb-1.5 block text-sm font-semibold text-gray-700">
                        Contact Email
                    </label>
                    <input type="email"
                           name="contact_email"
                           value="{{ $setting('contact_email') }}"
                           placeholder="Ministry email address"
                           class="w-full rounded-xl border-gray-200 text-sm focus:border-green-500 focus:ring-green-500">
                </div>

                <div>
                    <label class="mb-1.5 block text-sm font-semibold text-gray-700">
                        Contact Number
                    </label>
                    <input type="text"
                           name="contact_number"
                           value="{{ $setting('contact_number') }}"
                           placeholder="Ministry contact number"
                           class="w-full rounded-xl border-gray-200 text-sm focus:border-green-500 focus:ring-green-500">
                </div>

                <div class="md:col-span-2">
                    <label class="mb-1.5 block text-sm font-semibold text-gray-700">
                        Ministry Address
                    </label>
                    <textarea name="ministry_address"
                              rows="2"
                              placeholder="Enter ministry address"
                              class="w-full rounded-xl border-gray-200 text-sm focus:border-green-500 focus:ring-green-500">{{ $setting('ministry_address') }}</textarea>
                </div>

            </div>
        </section>

        {{-- REPORTING SETTINGS --}}
        <section id="reporting" class="mb-6 scroll-mt-6 rounded-2xl border border-gray-100 bg-white shadow-sm">
            <div class="flex items-center gap-3 border-b border-gray-100 p-5">
                <div class="flex h-11 w-11 items-center justify-center rounded-xl bg-blue-50 text-blue-700">
                    <i class="fa-solid fa-chart-column text-lg"></i>
                </div>
                <div>
                    <h2 class="font-bold text-gray-900">Reporting Configuration</h2>
                    <p class="text-xs text-gray-500">Configure reporting periods and date settings.</p>
                </div>
            </div>

            <div class="grid grid-cols-1 gap-5 p-5 md:grid-cols-2">

                <div>
                    <label class="mb-1.5 block text-sm font-semibold text-gray-700">
                        Current Reporting Year
                    </label>
                    <select name="reporting_year"
                            class="w-full rounded-xl border-gray-200 text-sm focus:border-green-500 focus:ring-green-500">
                        @for($year = now()->year - 3; $year <= now()->year + 3; $year++)
                            <option value="{{ $year }}"
                                @selected((int) $setting('reporting_year', now()->year) === $year)>
                                {{ $year }}
                            </option>
                        @endfor
                    </select>
                </div>

                <div>
                    <label class="mb-1.5 block text-sm font-semibold text-gray-700">
                        Timezone
                    </label>
                    <select name="timezone"
                            class="w-full rounded-xl border-gray-200 text-sm focus:border-green-500 focus:ring-green-500">
                        <option value="Asia/Manila"
                            @selected($setting('timezone', 'Asia/Manila') === 'Asia/Manila')>
                            Asia/Manila (Philippine Time)
                        </option>
                        <option value="UTC" @selected($setting('timezone') === 'UTC')>
                            UTC
                        </option>
                    </select>
                    <p class="mt-1 text-xs text-gray-400">
                        PSALM weekly reporting uses Asia/Manila.
                    </p>
                </div>

                <div>
                    <label class="mb-1.5 block text-sm font-semibold text-gray-700">
                        Week Starts On
                    </label>
                    <select name="week_starts_on"
                            class="w-full rounded-xl border-gray-200 text-sm focus:border-green-500 focus:ring-green-500">
                        <option value="monday" @selected($setting('week_starts_on', 'monday') === 'monday')>
                            Monday
                        </option>
                        <option value="sunday" @selected($setting('week_starts_on') === 'sunday')>
                            Sunday
                        </option>
                    </select>
                    <p class="mt-1 text-xs text-gray-400">
                        The official PSALM reporting week is Monday–Sunday.
                    </p>
                </div>

                <div>
                    <label class="mb-1.5 block text-sm font-semibold text-gray-700">
                        Date Display Format
                    </label>
                    <select name="date_format"
                            class="w-full rounded-xl border-gray-200 text-sm focus:border-green-500 focus:ring-green-500">
                        <option value="M d, Y" @selected($setting('date_format', 'M d, Y') === 'M d, Y')>
                            Nov 16, 2026
                        </option>
                        <option value="Y-m-d" @selected($setting('date_format') === 'Y-m-d')>
                            2026-11-16
                        </option>
                        <option value="d/m/Y" @selected($setting('date_format') === 'd/m/Y')>
                            16/11/2026
                        </option>
                    </select>
                </div>

                <div class="md:col-span-2 rounded-xl border border-blue-100 bg-blue-50 p-4">
                    <div class="flex items-start gap-3">
                        <i class="fa-solid fa-circle-info mt-0.5 text-blue-600"></i>
                        <div>
                            <p class="text-sm font-semibold text-blue-900">Reporting accuracy</p>
                            <p class="mt-1 text-xs leading-5 text-blue-800">
                                Changing the reporting year or timezone must not rewrite historical activity dates,
                                approved reports, or previously recorded campus and district assignments.
                            </p>
                        </div>
                    </div>
                </div>

            </div>
        </section>

        {{-- FOLLOW-UP SETTINGS --}}
        <section id="followup" class="mb-6 scroll-mt-6 rounded-2xl border border-gray-100 bg-white shadow-sm">
            <div class="flex items-center gap-3 border-b border-gray-100 p-5">
                <div class="flex h-11 w-11 items-center justify-center rounded-xl bg-amber-50 text-amber-700">
                    <i class="fa-solid fa-bell text-lg"></i>
                </div>
                <div>
                    <h2 class="font-bold text-gray-900">Follow-up Reminder Settings</h2>
                    <p class="text-xs text-gray-500">Configure reminders based on the last actual CCL session.</p>
                </div>
            </div>

            <div class="space-y-5 p-5">

                <div class="grid grid-cols-1 gap-4 md:grid-cols-3">

                    <div class="rounded-xl border border-blue-100 bg-blue-50 p-4">
                        <label class="mb-2 block text-sm font-semibold text-blue-900">
                            Follow-up Reminder
                        </label>
                        <div class="flex items-center gap-2">
                            <input type="number"
                                   min="1"
                                   name="followup_reminder_days"
                                   value="{{ $setting('followup_reminder_days', 7) }}"
                                   class="w-full rounded-lg border-blue-200 text-sm focus:border-blue-500 focus:ring-blue-500">
                            <span class="text-sm text-blue-800">days</span>
                        </div>
                        <p class="mt-2 text-xs text-blue-700">Suggested default: 7 days.</p>
                    </div>

                    <div class="rounded-xl border border-amber-100 bg-amber-50 p-4">
                        <label class="mb-2 block text-sm font-semibold text-amber-900">
                            Needs Attention
                        </label>
                        <div class="flex items-center gap-2">
                            <input type="number"
                                   min="1"
                                   name="followup_attention_days"
                                   value="{{ $setting('followup_attention_days', 14) }}"
                                   class="w-full rounded-lg border-amber-200 text-sm focus:border-amber-500 focus:ring-amber-500">
                            <span class="text-sm text-amber-800">days</span>
                        </div>
                        <p class="mt-2 text-xs text-amber-700">Suggested default: 14 days.</p>
                    </div>

                    <div class="rounded-xl border border-red-100 bg-red-50 p-4">
                        <label class="mb-2 block text-sm font-semibold text-red-900">
                            Priority Follow-up
                        </label>
                        <div class="flex items-center gap-2">
                            <input type="number"
                                   min="1"
                                   name="followup_priority_days"
                                   value="{{ $setting('followup_priority_days', 30) }}"
                                   class="w-full rounded-lg border-red-200 text-sm focus:border-red-500 focus:ring-red-500">
                            <span class="text-sm text-red-800">days</span>
                        </div>
                        <p class="mt-2 text-xs text-red-700">Suggested default: 30 days.</p>
                    </div>

                </div>

                <div class="rounded-xl border border-gray-200 p-4">
                    <div class="flex items-start gap-3">
                        <i class="fa-solid fa-circle-info mt-0.5 text-gray-500"></i>
                        <div>
                            <p class="text-sm font-semibold text-gray-800">Important monitoring rule</p>
                            <p class="mt-1 text-xs leading-5 text-gray-500">
                                These intervals are monitoring reminders, not automatic judgments
                                about a CCL Leader's commitment. Only actual conducted sessions
                                should count as activity. Cancelled or scheduled sessions must not
                                reset the follow-up timer.
                            </p>
                        </div>
                    </div>
                </div>

            </div>
        </section>

        {{-- REPORT WORKFLOW --}}
        <section id="workflow" class="mb-6 scroll-mt-6 rounded-2xl border border-gray-100 bg-white shadow-sm">
            <div class="flex items-center gap-3 border-b border-gray-100 p-5">
                <div class="flex h-11 w-11 items-center justify-center rounded-xl bg-purple-50 text-purple-700">
                    <i class="fa-solid fa-list-check text-lg"></i>
                </div>
                <div>
                    <h2 class="font-bold text-gray-900">Report Approval Workflow</h2>
                    <p class="text-xs text-gray-500">Configure the ministry report submission and approval process.</p>
                </div>
            </div>

            <div class="space-y-5 p-5">

                <label class="flex items-start gap-3 rounded-xl border border-gray-200 p-4">
                    <input type="checkbox"
                           name="approval_workflow_enabled"
                           value="1"
                           @checked($setting('approval_workflow_enabled', true))
                           class="mt-1 rounded border-gray-300 text-green-600 focus:ring-green-500">
                    <span>
                        <span class="block text-sm font-semibold text-gray-800">
                            Require report approval
                        </span>
                        <span class="mt-1 block text-xs text-gray-500">
                            Reports must go through the configured review and approval process
                            before being included in official totals.
                        </span>
                    </span>
                </label>

                <div>
                    <p class="mb-3 text-sm font-semibold text-gray-700">Report Status Sequence</p>

                    <div class="grid grid-cols-1 gap-3 sm:grid-cols-2 lg:grid-cols-5">
                        @foreach([
                            ['Draft', 'fa-pen-to-square', 'gray'],
                            ['Submitted', 'fa-paper-plane', 'blue'],
                            ['Reviewed', 'fa-magnifying-glass', 'purple'],
                            ['Approved', 'fa-circle-check', 'green'],
                            ['Returned for Revision', 'fa-rotate-left', 'amber'],
                        ] as $stage)
                            <div class="rounded-xl border border-gray-200 p-3">
                                <div class="mb-2 flex h-9 w-9 items-center justify-center rounded-lg bg-gray-50 text-gray-600">
                                    <i class="fa-solid {{ $stage[1] }}"></i>
                                </div>
                                <p class="text-xs font-semibold text-gray-800">{{ $stage[0] }}</p>
                            </div>
                        @endforeach
                    </div>
                </div>

                <div class="rounded-xl border border-purple-100 bg-purple-50 p-4">
                    <p class="text-sm font-semibold text-purple-900">Approval accountability</p>
                    <ul class="mt-2 list-inside list-disc space-y-1 text-xs leading-5 text-purple-800">
                        <li>Record who submitted each report.</li>
                        <li>Record who reviewed and approved each report.</li>
                        <li>Record who returned a report for revision.</li>
                        <li>Do not silently modify approved reports.</li>
                        <li>Record corrections in the audit log.</li>
                    </ul>
                </div>

            </div>
        </section>

        {{-- REPORTING DEFINITIONS --}}
        <section id="definitions" class="mb-6 scroll-mt-6 rounded-2xl border border-gray-100 bg-white shadow-sm">
            <div class="flex items-center gap-3 border-b border-gray-100 p-5">
                <div class="flex h-11 w-11 items-center justify-center rounded-xl bg-emerald-50 text-emerald-700">
                    <i class="fa-solid fa-book-open text-lg"></i>
                </div>
                <div>
                    <h2 class="font-bold text-gray-900">Official Reporting Definitions</h2>
                    <p class="text-xs text-gray-500">Maintain consistent ministry indicators throughout the system.</p>
                </div>
            </div>

            <div class="overflow-x-auto p-5">
                <table class="w-full min-w-[600px] text-left text-sm">
                    <thead class="bg-gray-50 text-xs uppercase text-gray-500">
                        <tr>
                            <th class="rounded-l-lg px-4 py-3">Indicator</th>
                            <th class="rounded-r-lg px-4 py-3">Official Definition</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-100">
                        <tr>
                            <td class="px-4 py-4 font-semibold text-gray-800">Evangelistic Contact (EC)</td>
                            <td class="px-4 py-4 text-gray-600">A distinct person with whom the Gospel was shared.</td>
                        </tr>
                        <tr>
                            <td class="px-4 py-4 font-semibold text-gray-800">Spiritual Interest (SI)</td>
                            <td class="px-4 py-4 text-gray-600">A distinct person who accepted Jesus Christ.</td>
                        </tr>
                        <tr>
                            <td class="px-4 py-4 font-semibold text-gray-800">Enrolled</td>
                            <td class="px-4 py-4 text-gray-600">A disciple who completed CCL Lesson 1.</td>
                        </tr>
                        <tr>
                            <td class="px-4 py-4 font-semibold text-gray-800">Decision</td>
                            <td class="px-4 py-4 text-gray-600">A disciple who completed CCL Lesson 5.</td>
                        </tr>
                        <tr>
                            <td class="px-4 py-4 font-semibold text-gray-800">Graduate</td>
                            <td class="px-4 py-4 text-gray-600">A disciple who completed CCL Lesson 10.</td>
                        </tr>
                    </tbody>
                </table>

                <div class="mt-4 rounded-xl border border-green-100 bg-green-50 p-4">
                    <div class="flex items-start gap-3">
                        <i class="fa-solid fa-lock mt-0.5 text-green-700"></i>
                        <div>
                            <p class="text-sm font-semibold text-green-900">Consistency protection</p>
                            <p class="mt-1 text-xs leading-5 text-green-800">
                                These are the official definitions used by the current PSALM specification.
                                Changes to reporting definitions should require authorized administrator
                                approval and must preserve historical reporting accuracy.
                            </p>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        {{-- SECURITY SETTINGS --}}
        <section id="security" class="mb-6 scroll-mt-6 rounded-2xl border border-gray-100 bg-white shadow-sm">
            <div class="flex items-center gap-3 border-b border-gray-100 p-5">
                <div class="flex h-11 w-11 items-center justify-center rounded-xl bg-red-50 text-red-700">
                    <i class="fa-solid fa-shield-halved text-lg"></i>
                </div>
                <div>
                    <h2 class="font-bold text-gray-900">Security and Data Privacy</h2>
                    <p class="text-xs text-gray-500">Protect ministry records and personal information.</p>
                </div>
            </div>

            <div class="space-y-4 p-5">

                @foreach([
                    ['Role-based access control', 'Users can only access features allowed by their assigned roles.'],
                    ['District and campus restrictions', 'Users can only access records within their authorized scope.'],
                    ['Secure authentication', 'Require authenticated access to protected ministry pages.'],
                    ['Audit logs', 'Keep a history of important record changes and approvals.'],
                    ['Input validation', 'Validate submitted information before saving it.'],
                    ['Secure session management', 'Protect user sessions and prevent unauthorized access.'],
                    ['Regular database backups', 'Maintain backups to support data recovery.'],
                ] as $securityItem)
                    <div class="flex items-start gap-3 rounded-xl border border-gray-100 p-4">
                        <div class="flex h-9 w-9 shrink-0 items-center justify-center rounded-lg bg-green-50 text-green-700">
                            <i class="fa-solid fa-shield-check"></i>
                        </div>
                        <div>
                            <p class="text-sm font-semibold text-gray-800">{{ $securityItem[0] }}</p>
                            <p class="mt-1 text-xs text-gray-500">{{ $securityItem[1] }}</p>
                        </div>
                        <span class="ml-auto rounded-full bg-blue-50 px-2.5 py-1 text-xs font-semibold text-blue-700">
                            System policy
                        </span>
                    </div>
                @endforeach

                <div class="rounded-xl border border-red-100 bg-red-50 p-4">
                    <div class="flex items-start gap-3">
                        <i class="fa-solid fa-triangle-exclamation mt-0.5 text-red-600"></i>
                        <div>
                            <p class="text-sm font-semibold text-red-900">Privacy reminder</p>
                            <p class="mt-1 text-xs leading-5 text-red-800">
                                Collect only the personal information necessary for ministry reporting.
                                Do not expose disciple information or confidential records to unauthorized users.
                            </p>
                        </div>
                    </div>
                </div>

            </div>
        </section>

        {{-- SAVE BUTTON --}}
        <div class="sticky bottom-4 z-20 flex flex-col gap-3 rounded-2xl border border-gray-200 bg-white/95 p-4 shadow-lg backdrop-blur sm:flex-row sm:items-center sm:justify-between">
            <div>
                <p class="text-sm font-semibold text-gray-800">System Configuration</p>
                <p class="text-xs text-gray-500">
                    Review your changes before saving.
                </p>
            </div>

            <div class="flex gap-2">
                <button type="reset"
                        class="rounded-xl border border-gray-200 px-5 py-2.5 text-sm font-semibold text-gray-600 hover:bg-gray-50">
                    Reset Form
                </button>

                @if($canUpdate)
                    <button type="submit"
                            class="inline-flex items-center gap-2 rounded-xl bg-green-600 px-6 py-2.5 text-sm font-semibold text-white hover:bg-green-700">
                        <i class="fa-solid fa-floppy-disk"></i>
                        Save Settings
                    </button>
                @else
                    <button type="button"
                            disabled
                            class="cursor-not-allowed rounded-xl bg-gray-300 px-6 py-2.5 text-sm font-semibold text-gray-600">
                        Save Route Not Configured
                    </button>
                @endif
            </div>
        </div>

    </form>
</div>
@endsection
