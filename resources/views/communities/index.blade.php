<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-col gap-2 sm:flex-row sm:items-center sm:justify-between">
            <div>
                <h2 class="text-2xl font-bold text-gray-900">
                    Communities
                </h2>
                <p class="mt-1 text-sm text-gray-500">
                    Manage the communities, wards, villages, and outreach locations covered by your programs.
                </p>
            </div>

            <a href="{{ route('communities.create') }}"
               class="inline-flex items-center justify-center rounded-lg bg-blue-600 px-5 py-3 text-sm font-semibold text-white shadow hover:bg-blue-700 transition">
                + Add Community
            </a>
        </div>
    </x-slot>

    <div class="py-6">
        <div class="mx-auto max-w-7xl space-y-6 sm:px-6 lg:px-8">

            @if(session('success'))
                <div class="rounded-xl border border-green-200 bg-green-50 px-4 py-3 text-sm text-green-700 shadow-sm">
                    {{ session('success') }}
                </div>
            @endif

            <div class="overflow-hidden rounded-2xl bg-white shadow">
                <div class="border-b border-gray-100 px-6 py-4">
                    <h3 class="text-lg font-bold text-gray-900">Community List</h3>
                    <p class="mt-1 text-sm text-gray-500">
                        View all registered communities and their location details.
                    </p>
                </div>

                <div class="overflow-x-auto">
                    <table class="min-w-full border-collapse">
                        <thead class="bg-gray-50">
                            <tr class="text-left text-sm font-semibold text-gray-600">
                                <th class="px-6 py-4">Name</th>
                                <th class="px-6 py-4">County</th>
                                <th class="px-6 py-4">Sub County</th>
                                <th class="px-6 py-4">Ward</th>
                                <th class="px-6 py-4">Village</th>
                                <th class="px-6 py-4">Actions</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-100">
                            @forelse($communities as $community)
                                <tr class="hover:bg-gray-50 transition">
                                    <td class="px-6 py-4 font-semibold text-gray-900">
                                        {{ $community->name }}
                                    </td>
                                    <td class="px-6 py-4 text-sm text-gray-700">
                                        {{ $community->county ?: '—' }}
                                    </td>
                                    <td class="px-6 py-4 text-sm text-gray-700">
                                        {{ $community->sub_county ?: '—' }}
                                    </td>
                                    <td class="px-6 py-4 text-sm text-gray-700">
                                        {{ $community->ward ?: '—' }}
                                    </td>
                                    <td class="px-6 py-4 text-sm text-gray-700">
                                        {{ $community->village ?: '—' }}
                                    </td>
                                    <td class="px-6 py-4">
                                        <div class="flex flex-wrap gap-2">
                                            <a href="{{ route('communities.show', $community) }}"
                                               class="rounded-lg bg-slate-100 px-3 py-2 text-sm font-medium text-slate-700 hover:bg-slate-200 transition">
                                                View
                                            </a>

                                            <a href="{{ route('communities.edit', $community) }}"
                                               class="rounded-lg bg-amber-100 px-3 py-2 text-sm font-medium text-amber-700 hover:bg-amber-200 transition">
                                                Edit
                                            </a>

                                            <form action="{{ route('communities.destroy', $community) }}" method="POST"
                                                  onsubmit="return confirm('Are you sure you want to delete this community?');">
                                                @csrf
                                                @method('DELETE')

                                                <button type="submit"
                                                        class="rounded-lg bg-red-100 px-3 py-2 text-sm font-medium text-red-700 hover:bg-red-200 transition">
                                                    Delete
                                                </button>
                                            </form>
                                        </div>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="6" class="px-6 py-10 text-center text-sm text-gray-500">
                                        No communities have been added yet.
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                @if($communities->hasPages())
                    <div class="border-t border-gray-100 px-6 py-4">
                        {{ $communities->links() }}
                    </div>
                @endif
            </div>
        </div>
    </div>
</x-app-layout>