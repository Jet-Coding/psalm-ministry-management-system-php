@extends('layouts.admin')

@section('content')
@php
    $isEdit = isset($cclLeader);
@endphp

<div class="max-w-4xl mx-auto space-y-6">

    {{-- Header --}}
    <div>
        <h1 class="text-2xl font-bold text-gray-800">
            {{ $isEdit ? 'Edit CCL Leader' : 'Add CCL Leader' }}
        </h1>

        <p class="text-sm text-gray-500 mt-1">
            {{ $isEdit ? 'Update CCL leader information.' : 'Register a new Caring Circle Leader.' }}
        </p>
    </div>

    {{-- Validation Errors --}}
    @if($errors->any())
        <div class="p-4 bg-red-50 border border-red-200 rounded-lg text-red-700">
            <p class="font-semibold mb-2">Please correct the following errors:</p>
            <ul class="list-disc list-inside text-sm space-y-1">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    {{-- Form --}}
    <div class="bg-white border border-gray-200 rounded-xl shadow-sm p-6">

        <form method="POST"
              action="{{ $isEdit
                    ? route('admin.ccl-leaders.update', $cclLeader)
                    : route('admin.ccl-leaders.store') }}">

            @csrf

            @if($isEdit)
                @method('PUT')
            @endif

            <div class="grid grid-cols-1 md:grid-cols-2 gap-5">

                {{-- Name --}}
                <div class="md:col-span-2">
                    <label for="name" class="block text-sm font-medium text-gray-700 mb-1">
                        Full Name <span class="text-red-500">*</span>
                    </label>

                    <input type="text"
                           id="name"
                           name="name"
                           value="{{ old('name', $cclLeader->name ?? '') }}"
                           required
                           class="w-full rounded-lg border border-gray-300 px-4 py-2 focus:ring-2 focus:ring-green-500 focus:border-green-500"
                           placeholder="Enter full name">
                </div>

                {{-- Email --}}
                <div>
                    <label for="email" class="block text-sm font-medium text-gray-700 mb-1">
                        Email Address
                    </label>

                    <input type="email"
                           id="email"
                           name="email"
                           value="{{ old('email', $cclLeader->email ?? '') }}"
                           class="w-full rounded-lg border border-gray-300 px-4 py-2 focus:ring-2 focus:ring-green-500 focus:border-green-500"
                           placeholder="Enter email address">
                </div>

                {{-- Phone --}}
                <div>
                    <label for="phone" class="block text-sm font-medium text-gray-700 mb-1">
                        Phone Number
                    </label>

                    <input type="text"
                           id="phone"
                           name="phone"
                           value="{{ old('phone', $cclLeader->phone ?? '') }}"
                           class="w-full rounded-lg border border-gray-300 px-4 py-2 focus:ring-2 focus:ring-green-500 focus:border-green-500"
                           placeholder="Enter phone number">
                </div>

                {{-- Campus --}}
                <div class="md:col-span-2">
                    <label for="campus" class="block text-sm font-medium text-gray-700 mb-1">
                        Campus
                    </label>

                    <input type="text"
                           id="campus"
                           name="campus"
                           value="{{ old('campus', $cclLeader->campus ?? '') }}"
                           class="w-full rounded-lg border border-gray-300 px-4 py-2 focus:ring-2 focus:ring-green-500 focus:border-green-500"
                           placeholder="Enter assigned campus">
                </div>

                {{-- Status --}}
                <div class="md:col-span-2">
                    <label for="is_active" class="block text-sm font-medium text-gray-700 mb-1">
                        Leader Status
                    </label>

                    <select id="is_active"
                            name="is_active"
                            required
                            class="w-full rounded-lg border border-gray-300 px-4 py-2 focus:ring-2 focus:ring-green-500 focus:border-green-500">

                        <option value="1"
                            {{ (string) old('is_active', $cclLeader->is_active ?? 1) === '1' ? 'selected' : '' }}>
                            Active
                        </option>

                        <option value="0"
                            {{ (string) old('is_active', $cclLeader->is_active ?? 1) === '0' ? 'selected' : '' }}>
                            Inactive
                        </option>

                    </select>
                </div>

            </div>

            {{-- Actions --}}
            <div class="flex flex-col sm:flex-row justify-end gap-3 mt-8 pt-5 border-t border-gray-100">

                <a href="{{ route('admin.ccl-leaders.index') }}"
                   class="px-5 py-2 text-center bg-gray-100 text-gray-700 rounded-lg hover:bg-gray-200">
                    Cancel
                </a>

                <button type="submit"
                        class="px-5 py-2 bg-green-600 text-white rounded-lg hover:bg-green-700">
                    {{ $isEdit ? 'Update CCL Leader' : 'Save CCL Leader' }}
                </button>

            </div>

        </form>

    </div>

</div>
@endsection