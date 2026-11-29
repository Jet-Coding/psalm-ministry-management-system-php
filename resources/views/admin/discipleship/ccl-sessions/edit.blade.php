@extends('layouts.admin')

@section('content')
<div class="max-w-3xl mx-auto space-y-6">

    <div>
        <h1 class="text-2xl font-bold text-green-700">Edit CCL Session</h1>
        <p class="text-gray-500 mt-1">
            Disciple: {{ $discipleship->name }}
        </p>
    </div>

    @if($errors->any())
        <div class="p-4 rounded-lg bg-red-50 text-red-700">
            <ul class="list-disc pl-5">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form method="POST"
          action="{{ route('admin.discipleship.ccl-sessions.update', [$discipleship, $cclSession]) }}"
          class="space-y-5 rounded-xl border border-green-100 bg-white p-6 shadow-sm">

        @csrf
        @method('PUT')

        <div>
            <label class="w-full rounded-lg border-gray-200 focus:border-green-600 focus:ring-green-600">
                Lesson Number
            </label>
            <select name="lesson_number" required
                    class="w-full rounded-lg border-gray-200 focus:border-green-600 focus:ring-green-600">
                @for($i = 1; $i <= 10; $i++)
                    <option value="{{ $i }}"
                        {{ old('lesson_number', $cclSession->lesson_number) == $i ? 'selected' : '' }}>
                        Lesson {{ $i }}
                    </option>
                @endfor
            </select>
        </div>

        <div>
            <label class="w-full rounded-lg border-gray-200 focus:border-green-600 focus:ring-green-600">
                Session Date
            </label>
            <input type="date" name="session_date" required
                   value="{{ old('session_date', $cclSession->session_date->format('Y-m-d')) }}"
                   class="w-full rounded-lg border-gray-300">
        </div>

        <div>
            <label class="rounded border-green-300 text-green-700 focus:ring-green-600">
                <input type="hidden" name="session_conducted" value="0">
                <input type="checkbox" name="session_conducted" value="1"
                       {{ old('session_conducted', $cclSession->session_conducted) ? 'checked' : '' }}>
                Session was conducted
            </label>
        </div>

        <div>
            <label class="rounded border-green-300 text-green-700 focus:ring-green-600">
                <input type="hidden" name="lesson_completed" value="0">
                <input type="checkbox" name="lesson_completed" value="1"
                       {{ old('lesson_completed', $cclSession->lesson_completed) ? 'checked' : '' }}>
                Lesson was completed
            </label>
        </div>

        <div>
            <label class="block text-sm font-medium text-gray-700 mb-2">
                Notes
            </label>
            <textarea name="notes" rows="4"
                      class="w-full rounded-lg border-gray-200 focus:border-green-600 focus:ring-green-600">{{ old('notes', $cclSession->notes) }}</textarea>
        </div>

        <div class="flex justify-end gap-3">
            <a href="{{ route('admin.discipleship.ccl-sessions.index', $discipleship) }}"
               class="rounded-lg border border-green-200 px-4 py-2 text-green-700 transition hover:bg-green-100">
                Cancel
            </a>

            <button type="submit"
                    class="rounded-lg bg-green-700 px-5 py-2 font-semibold text-white shadow-sm transition hover:bg-green-600 focus:outline-none focus:ring-2 focus:ring-green-600 focus:ring-offset-2">
                Update Session
            </button>
        </div>
    </form>
</div>
@endsection
