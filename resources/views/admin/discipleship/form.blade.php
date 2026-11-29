@extends('layouts.admin')

@section('content')
@php
    $isEdit = isset($discipleship);
@endphp

<div class="space-y-6">

    {{-- PAGE HEADER --}}
    <div class="flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between">
        <div>
            <div class="flex items-center gap-2 text-sm text-green-700">
                <a href="{{ route('dashboard') }}" class="transition hover:text-emerald-500">
                    PSALM
                </a>
                <i class="fa-solid fa-chevron-right text-xs"></i>
                <a href="{{ route('admin.discipleship.index') }}" class="transition hover:text-emerald-500">
                    Discipleship
                </a>
                <i class="fa-solid fa-chevron-right text-xs"></i>
                <span>{{ $isEdit ? 'Edit Disciple' : 'Add Disciple' }}</span>
            </div>

            <h1 class="mt-2 text-2xl font-bold text-green-700">
                {{ $isEdit ? 'Edit Disciple' : 'Register New Disciple' }}
            </h1>

            <p class="mt-1 text-sm text-gray-500">
                {{ $isEdit
                    ? 'Update the disciple information below.'
                    : 'Enter the information of the new disciple.' }}
            </p>
        </div>

        <a href="{{ route('admin.discipleship.index') }}"
           class="inline-flex items-center justify-center gap-2 rounded-xl border border-green-200 bg-white px-4 py-2.5 text-sm font-semibold text-green-700 transition hover:bg-green-100">
            <i class="fa-solid fa-arrow-left"></i>
            Back to Disciples
        </a>
    </div>

    {{-- VALIDATION ERRORS --}}
    @if($errors->any())
        <div class="rounded-xl border border-red-200 bg-red-50 p-4">
            <div class="flex items-center gap-2 font-semibold text-red-700">
                <i class="fa-solid fa-circle-exclamation"></i>
                Please correct the following errors:
            </div>

            <ul class="mt-2 list-inside list-disc space-y-1 text-sm text-red-600">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    {{-- FORM CARD --}}
    <div class="overflow-hidden rounded-2xl border border-gray-100 bg-white shadow-sm">

        {{-- CARD HEADER --}}
        <div class="border-b border-green-100 bg-gradient-to-r from-green-100/70 via-white to-white p-5 sm:p-6">
            <div class="flex items-center gap-3">
                <div>
                    <h2 class="font-semibold text-gray-900">
                        Disciple Information
                    </h2>
                    <p class="mt-1 text-xs text-gray-500">
                        Fields marked with <span class="text-red-500">*</span> are required.
                    </p>
                </div>
            </div>
        </div>

        {{-- FORM --}}
        <form
            action="{{ $isEdit
                ? route('admin.discipleship.update', $discipleship->id)
                : route('admin.discipleship.store') }}"
            method="POST"
            class="p-5 sm:p-6"
        >
            @csrf

            @if($isEdit)
                @method('PUT')
            @endif

            <div class="space-y-6">

                {{-- PERSONAL INFORMATION --}}
                <div>
                    <div class="mb-4 flex items-center gap-2">
                        <i class="fa-solid fa-id-card text-green-700"></i>
                        <h3 class="font-semibold text-gray-800">
                            Personal Information
                        </h3>
                    </div>

                    <div class="grid grid-cols-1 gap-5 md:grid-cols-2">

                        {{-- FULL NAME --}}
                        <div>
                            <label for="name"
                                   class="mb-2 block text-sm font-medium text-gray-700">
                                Full Name <span class="text-red-500">*</span>
                            </label>

                            <input
                                type="text"
                                id="name"
                                name="name"
                                value="{{ old('name', $discipleship->name ?? '') }}"
                                placeholder="Enter full name"
                                required
                                maxlength="255"
                                class="w-full rounded-xl border-gray-200 px-4 py-3 text-sm focus:border-green-600 focus:ring-green-600 @error('name') border-red-400 @enderror"
                            >

                            @error('name')
                                <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
                            @enderror
                        </div>

                        {{-- EMAIL --}}
                        <div>
                            <label for="email"
                                   class="mb-2 block text-sm font-medium text-gray-700">
                                Email Address <span class="text-red-500">*</span>
                            </label>

                            <input
                                type="email"
                                id="email"
                                name="email"
                                value="{{ old('email', $discipleship->email ?? '') }}"
                                placeholder="example@email.com"
                                required
                                maxlength="255"
                                class="w-full rounded-xl border-gray-200 px-4 py-3 text-sm focus:border-green-600 focus:ring-green-600 @error('email') border-red-400 @enderror"
                            >

                            @error('email')
                                <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
                            @enderror
                        </div>

                        {{-- PHONE --}}
                        <div>
                            <label for="phone"
                                   class="mb-2 block text-sm font-medium text-gray-700">
                                Phone Number <span class="text-red-500">*</span>
                            </label>

                            <input
                                type="tel"
                                id="phone"
                                name="phone"
                                value="{{ old('phone', $discipleship->phone ?? '') }}"
                                placeholder="e.g. 09XXXXXXXXX"
                                required
                                class="w-full rounded-xl border-gray-200 px-4 py-3 text-sm focus:border-green-600 focus:ring-green-600 @error('phone') border-red-400 @enderror"
                            >

                            @error('phone')
                                <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
                            @enderror
                        </div>

                        {{-- CAMPUS --}}
                        <div>
                            <label for="campus"
                                   class="mb-2 block text-sm font-medium text-gray-700">
                                Campus
                            </label>

                            <input
                                type="text"
                                id="campus"
                                name="campus"
                                value="{{ old('campus', $discipleship->campus ?? '') }}"
                                placeholder="Enter campus name"
                                class="w-full rounded-xl border-gray-200 px-4 py-3 text-sm focus:border-green-600 focus:ring-green-600 @error('campus') border-red-400 @enderror"
                            >

                            @error('campus')
                                <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
                            @enderror
                        </div>

                        {{-- CCL Leader --}}
                        <div>
                            <label for="ccl_leader_id" class="block text-sm font-medium text-gray-700">
                                Assigned CCL Leader
                            </label>

                            <select
                                name="ccl_leader_id"
                                id="ccl_leader_id"
                                class="mt-1 block w-full rounded-lg border-gray-300 shadow-sm focus:border-green-500 focus:ring-green-500"
                            >
                                <option value="">No CCL Leader Assigned</option>

                                @foreach($leaders as $leader)
                                    <option
                                        value="{{ $leader->id }}"
                                        {{ old('ccl_leader_id', $discipleship->ccl_leader_id ?? '') == $leader->id ? 'selected' : '' }}
                                    >
                                        {{ $leader->name }}
                                        @if($leader->campus)
                                            — {{ $leader->campus }}
                                        @endif
                                    </option>
                                @endforeach
                            </select>

                            @error('ccl_leader_id')
                                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                            @enderror
                        </div>

                    </div>
                </div>

                {{-- ADDRESS INFORMATION --}}
                <div class="border-t border-gray-100 pt-6">
                    <div class="mb-4 flex items-center gap-2">
                        <i class="fa-solid fa-location-dot text-green-700"></i>
                        <h3 class="font-semibold text-gray-800">
                            Address Information
                        </h3>
                    </div>

                    <div>
                        <label for="address"
                               class="mb-2 block text-sm font-medium text-gray-700">
                            Complete Address
                        </label>

                        <textarea
                            id="address"
                            name="address"
                            rows="4"
                            placeholder="House number, street, barangay, city, province..."
                            class="w-full rounded-xl border-gray-200 px-4 py-3 text-sm focus:border-green-600 focus:ring-green-600 @error('address') border-red-400 @enderror"
                        >{{ old('address', $discipleship->address ?? '') }}</textarea>

                        @error('address')
                            <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
                        @enderror
                    </div>
                </div>

                {{-- FORM ACTIONS --}}
                <div class="flex flex-col-reverse gap-3 border-t border-gray-100 pt-6 sm:flex-row sm:justify-end">

                    <a href="{{ route('admin.discipleship.index') }}"
                       class="inline-flex items-center justify-center gap-2 rounded-xl border border-green-200 px-6 py-3 text-sm font-semibold text-green-700 transition hover:bg-green-100">
                        <i class="fa-solid fa-xmark"></i>
                        Cancel
                    </a>

                    <button
                        type="submit"
                        class="inline-flex items-center justify-center gap-2 rounded-xl bg-green-700 px-6 py-3 text-sm font-semibold text-white shadow-sm transition hover:bg-green-600 focus:outline-none focus:ring-2 focus:ring-green-600 focus:ring-offset-2">
                        <i class="fa-solid fa-floppy-disk"></i>
                        {{ $isEdit ? 'Update Disciple' : 'Save Disciple' }}
                    </button>

                </div>

            </div>
        </form>
    </div>

    {{-- INFORMATION NOTE --}}
    <div class="flex items-start gap-3 rounded-xl border border-green-100 bg-green-100/60 p-4">
        <i class="fa-solid fa-circle-info mt-0.5 text-green-700"></i>
        <div>
            <h3 class="text-sm font-semibold text-green-900">
                Important Information
            </h3>
            <p class="mt-1 text-xs leading-5 text-green-800">
                Make sure the disciple's contact information is correct.
                CCL lesson tracking, discipler assignments, and milestone records
                will be managed through their discipleship profile in the next stages.
            </p>
        </div>
    </div>

</div>
@endsection
