@extends('layouts.admin')

@section('content')
<div class="max-w-4xl mx-auto space-y-6">

    <div class="flex items-center justify-between">
        <div>
            <h1 class="text-2xl font-bold text-green-700">Record CCL Session</h1>
            <p class="text-gray-500 mt-1">
                Disciple: {{ $discipleship->name }}
            </p>
        </div>

        <a href="{{ route('admin.discipleship.ccl-sessions.index', $discipleship) }}"
           class="px-4 py-2 rounded-lg border border-green-200 text-green-700 transition hover:bg-green-100">
            Back to Sessions
        </a>
    </div>

    @if ($errors->any())
        <div class="p-4 rounded-lg bg-red-50 text-red-700">
            <ul class="list-disc list-inside">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <div class="rounded-xl border border-green-100 bg-white p-6 shadow-sm">
        <form method="POST"
              action="{{ route('admin.discipleship.ccl-sessions.store', $discipleship) }}"
              class="space-y-5">
            @csrf

            <div>
                <label class="block text-sm font-medium text-gray-700 mb-2">
                    CCL Lesson Number
                </label>
                <select name="lesson_number" required
                        class="w-full rounded-lg border-gray-300 focus:border-green-600 focus:ring-green-600">
                    <option value="">Select Lesson</option>
                    @for ($i = 1; $i <= 10; $i++)
                        <option value="{{ $i }}" @selected(old('lesson_number') == $i)>
                            Lesson {{ $i }}
                        </option>
                    @endfor
                </select>
                @error('lesson_number')
                    <p class="text-red-600 text-sm mt-1">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label class="block text-sm font-medium text-gray-700 mb-2">
                    Session Date
                </label>
                <input type="date" name="session_date"
                       value="{{ old('session_date', now()->toDateString()) }}"
                       required
                       class="w-full rounded-lg border-gray-300 focus:border-green-500 focus:ring-green-500">
                @error('session_date')
                    <p class="text-red-600 text-sm mt-1">{{ $message }}</p>
                @enderror
            </div>

            <div class="space-y-4">
                <div class="flex items-start gap-3">
                    <input type="hidden" name="session_conducted" value="0">
                    <input type="checkbox" name="session_conducted" value="1"
                           id="session_conducted"
                           @checked(old('session_conducted', '1') == '1')
                           class="mt-1 rounded border-green-300 text-green-700 focus:ring-green-600">
                    <label for="session_conducted" class="text-sm text-gray-700">
                        <span class="font-semibold block">Session Conducted</span>
                        Check if the actual CCL meeting took place.
                    </label>
                </div>

                <div class="flex items-start gap-3">
                    <input type="hidden" name="lesson_completed" value="0">
                    <input type="checkbox" name="lesson_completed" value="1"
                           id="lesson_completed"
                           @checked(old('lesson_completed') == '1')
                           class="mt-1 rounded border-gray-300 text-green-600">
                    <label for="lesson_completed" class="text-sm text-gray-700">
                        <span class="font-semibold block">Lesson Completed</span>
                        Check if the disciple completed this lesson.
                        Completion requires approval.
                    </label>
                </div>
            </div>

            <div>
                <label class="block text-sm font-medium text-gray-700 mb-2">
                    Session Notes
                </label>
                <textarea name="notes" rows="4"
                          class="w-full rounded-lg border-gray-300 focus:border-green-500 focus:ring-green-500"
                          placeholder="Enter session observations or remarks...">{{ old('notes') }}</textarea>
                @error('notes')
                    <p class="text-red-600 text-sm mt-1">{{ $message }}</p>
                @enderror
            </div>

            <div class="flex justify-end gap-3">
                <a href="{{ route('admin.discipleship.ccl-sessions.index', $discipleship) }}"
                   class="rounded-lg border border-green-200 px-5 py-2 text-green-700 transition hover:bg-green-100">
                    Cancel
                </a>

                <button type="submit"
                        class="rounded-lg bg-green-700 px-5 py-2 font-semibold text-white shadow-sm transition hover:bg-green-600 focus:outline-none focus:ring-2 focus:ring-green-600 focus:ring-offset-2">
                    Save Session
                </button>
            </div>
        </form>
    </div>
</div>
@endsection
