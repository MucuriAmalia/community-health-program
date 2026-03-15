<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-col gap-2 sm:flex-row sm:items-center sm:justify-between">
            <div>
                <h2 class="text-2xl font-bold text-gray-900">
                    Community Details
                </h2>
                <p class="mt-1 text-sm text-gray-500">
                    View the full details of this registered community.
                </p>
            </div>

            <div class="flex flex-wrap gap-3">
                <a href="{{ route('communities.edit', $community) }}"
                   class="inline-flex items-center justify-center rounded-lg bg-amber-500 px-5 py-3 text-sm font-semibold text-white shadow hover:bg-amber-600 transition">
                    Edit Community
                </a>

                <a href="{{ route('communities.index') }}"
                   class="inline-flex items-center justify-center rounded-lg bg-gray-100 px-5 py-3 text-sm font-semibold text-gray-700 shadow-sm hover:bg-gray-200 transition">
                    Back to Communities
                </a>
            </div>
        </div>
    </x-slot>

    <div class="py-6">
        <div class="mx-auto max-w-5xl space-y-6 sm:px-6 lg:px-8">

            @if(session('success'))
                <div class="rounded-xl border border-green-200 bg-green-50 px-4 py-3 text-sm text-green-700 shadow-sm">
                    {{ session('success') }}
                </div>
            @endif

            <div class="overflow-hidden rounded-2xl bg-white shadow">
                <div class="border-b border-gray-100 px-6 py-4">
                    <h3 class="text-lg font-bold text-gray-900">{{ $community->name }}</h3>
                    <p class="mt-1 text-sm text-gray-500">
                        Community location and outreach coverage information.
                    </p>
                </div>

                <div class="grid grid-cols-1 gap-6 px-6 py-6 md:grid-cols-2">
                    <div>
                        <p class="text-sm font-medium text-gray-500">Community Name</p>
                        <p class="mt-1 text-base font-semibold text-gray-900">
                            {{ $community->name }}
                        </p>
                    </div>

                    <div>
                        <p class="text-sm font-medium text-gray-500">County</p>
                        <p class="mt-1 text-base text-gray-900">
                            {{ $community->county ?: 'Not provided' }}
                        </p>
                    </div>

                    <div>
                        <p class="text-sm font-medium text-gray-500">Sub County</p>
                        <p class="mt-1 text-base text-gray-900">
                            {{ $community->sub_county ?: 'Not provided' }}
                        </p>
                    </div>

                    <div>
                        <p class="text-sm font-medium text-gray-500">Ward</p>
                        <p class="mt-1 text-base text-gray-900">
                            {{ $community->ward ?: 'Not provided' }}
                        </p>
                    </div>

                    <div>
                        <p class="text-sm font-medium text-gray-500">Village</p>
                        <p class="mt-1 text-base text-gray-900">
                            {{ $community->village ?: 'Not provided' }}
                        </p>
                    </div>

                    <div>
                        <p class="text-sm font-medium text-gray-500">Created</p>
                        <p class="mt-1 text-base text-gray-900">
                            {{ $community->created_at?->format('d M Y, h:i A') }}
                        </p>
                    </div>

                    <div class="md:col-span-2">
                        <p class="text-sm font-medium text-gray-500">Description</p>
                        <div class="mt-2 rounded-xl bg-gray-50 px-4 py-4 text-sm leading-7 text-gray-700">
                            {{ $community->description ?: 'No description provided.' }}
                        </div>
                    </div>
                </div>

                <div class="border-t border-gray-100 px-6 py-4">
                    <form action="{{ route('communities.destroy', $community) }}" method="POST"
                          onsubmit="return confirm('Are you sure you want to delete this community?');">
                        @csrf
                        @method('DELETE')

                        <button type="submit"
                                class="inline-flex items-center justify-center rounded-lg bg-red-600 px-5 py-3 text-sm font-semibold text-white shadow hover:bg-red-700 transition">
                            Delete Community
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>