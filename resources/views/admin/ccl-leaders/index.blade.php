@extends('layouts.admin')

@section('content')
<div class="space-y-6">

    {{-- Header --}}
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
        <div>
            <h1 class="text-2xl font-bold text-gray-800">CCL Leaders</h1>
            <p class="text-sm text-gray-500 mt-1">
                Manage your Caring Circle Leaders
            </p>
        </div>

        <a href="{{ route('admin.ccl-leaders.create') }}"
           class="inline-flex items-center justify-center px-4 py-2 bg-green-600 text-white rounded-lg hover:bg-green-700">
            + Add CCL Leader
        </a>
    </div>

    {{-- Flash Messages --}}
    @if(session('success'))
        <div class="p-4 bg-green-50 border border-green-200 text-green-700 rounded-lg">
            {{ session('success') }}
        </div>
    @endif

    @if(session('error'))
        <div class="p-4 bg-red-50 border border-red-200 text-red-700 rounded-lg">
            {{ session('error') }}
        </div>
    @endif

    {{-- Summary --}}
    <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">

        <div class="bg-white border border-gray-200 rounded-xl p-5 shadow-sm">
            <p class="text-sm text-gray-500">Total CCL Leaders</p>
            <h2 class="text-2xl font-bold text-gray-800 mt-2">
                {{ $leaders->total() }}
            </h2>
        </div>

        <div class="bg-white border border-gray-200 rounded-xl p-5 shadow-sm">
            <p class="text-sm text-gray-500">Active on This Page</p>
            <h2 class="text-2xl font-bold text-green-700 mt-2">
                {{ $leaders->where('is_active', true)->count() }}
            </h2>
        </div>

        <div class="bg-white border border-gray-200 rounded-xl p-5 shadow-sm">
            <p class="text-sm text-gray-500">Inactive on This Page</p>
            <h2 class="text-2xl font-bold text-gray-500 mt-2">
                {{ $leaders->where('is_active', false)->count() }}
            </h2>
        </div>

    </div>

    {{-- Search --}}
    <div class="bg-white border border-gray-200 rounded-xl p-5 shadow-sm">
        <form method="GET" action="{{ route('admin.ccl-leaders.index') }}"
              class="flex flex-col sm:flex-row gap-3">

            <input type="text"
                   name="search"
                   value="{{ request('search') }}"
                   placeholder="Search by name, email, phone, or campus..."
                   class="flex-1 border border-gray-300 rounded-lg px-4 py-2 focus:ring-2 focus:ring-green-500 focus:border-green-500">

            <button type="submit"
                    class="px-5 py-2 bg-green-600 text-white rounded-lg hover:bg-green-700">
                Search
            </button>

            <a href="{{ route('admin.ccl-leaders.index') }}"
               class="px-5 py-2 bg-gray-100 text-gray-700 rounded-lg hover:bg-gray-200 text-center">
                Reset
            </a>
        </form>
    </div>

    {{-- Leaders Table --}}
    <div class="bg-white border border-gray-200 rounded-xl shadow-sm overflow-hidden">

        <div class="p-5 border-b border-gray-100">
            <h2 class="font-semibold text-gray-800">Registered CCL Leaders</h2>
        </div>

        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-gray-200">

                <thead class="bg-gray-50">
                    <tr>
                        <th class="px-5 py-3 text-left text-xs font-semibold text-gray-500 uppercase">Name</th>
                        <th class="px-5 py-3 text-left text-xs font-semibold text-gray-500 uppercase">Contact</th>
                        <th class="px-5 py-3 text-left text-xs font-semibold text-gray-500 uppercase">Campus</th>
                        <th class="px-4 py-3 text-left text-xs font-semibold text-gray-500 uppercase tracking-wider">Assigned Disciples</th>
                        <th class="px-5 py-3 text-left text-xs font-semibold text-gray-500 uppercase">Status</th>
                        <th class="px-5 py-3 text-right text-xs font-semibold text-gray-500 uppercase">Actions</th>
                    </tr>
                </thead>

                <tbody class="divide-y divide-gray-100">

                    @forelse($leaders as $leader)
                        <tr class="hover:bg-gray-50">

                            <td class="px-5 py-4">
                                <p class="font-medium text-gray-800">
                                    {{ $leader->name }}
                                </p>
                                <p class="text-sm text-gray-500">
                                    {{ $leader->email ?: 'No email provided' }}
                                </p>
                            </td>

                            <td class="px-5 py-4 text-sm text-gray-600">
                                {{ $leader->phone ?: '—' }}
                            </td>

                            <td class="px-5 py-4 text-sm text-gray-600">
                                {{ $leader->campus ?: '—' }}
                            </td>

                            <td class="px-4 py-3 text-sm">
                                <a href="{{ route('admin.ccl-leaders.show', $leader) }}"
                                class="font-semibold text-green-700 hover:text-green-900 hover:underline">
                                    {{ $leader->disciples_count }}
                                </a>
                            </td>

                            <td class="px-5 py-4">
                                @if($leader->is_active)
                                    <span class="px-3 py-1 text-xs font-medium rounded-full bg-green-100 text-green-700">
                                        Active
                                    </span>
                                @else
                                    <span class="px-3 py-1 text-xs font-medium rounded-full bg-gray-100 text-gray-600">
                                        Inactive
                                    </span>
                                @endif
                            </td>

                            <td class="px-5 py-4 text-right whitespace-nowrap">

                                <a href="{{ route('admin.ccl-leaders.edit', $leader) }}"
                                   class="text-blue-600 hover:text-blue-800 text-sm font-medium">
                                    Edit
                                </a>

                                <form action="{{ route('admin.ccl-leaders.destroy', $leader) }}"
                                      method="POST"
                                      class="inline-block ml-3"
                                      onsubmit="return confirm('Are you sure you want to delete this CCL Leader?')">

                                    @csrf
                                    @method('DELETE')

                                    <button type="submit"
                                            class="text-red-600 hover:text-red-800 text-sm font-medium">
                                        Delete
                                    </button>
                                </form>

                            </td>
                        </tr>

                    @empty
                        <tr>
                            <td colspan="5" class="px-5 py-12 text-center text-gray-400">
                                No CCL Leaders registered yet.
                            </td>
                        </tr>
                    @endforelse

                </tbody>
            </table>
        </div>

        <div class="p-5 border-t border-gray-100">
            {{ $leaders->links() }}
        </div>

    </div>

</div>
@endsection
