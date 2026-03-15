<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-col gap-2 sm:flex-row sm:items-center sm:justify-between">
            <div>
                <h2 class="text-2xl font-bold text-gray-900">
                    Edit Community
                </h2>
                <p class="mt-1 text-sm text-gray-500">
                    Update the details of this community and keep your outreach records accurate.
                </p>
            </div>

              <div class="flex flex-wrap gap-3">
                  <a href="{{ route('communities.show', $community) }}"
                    class="inline-flex items-center justify-center rounded-lg bg-slate-100 px-5 py-3 text-sm font-semibold text-slate-700 shadow-sm hover:bg-slate-200 transition">
                      View Community
                  </a>

                  <a href="{{ route('communities.index') }}"
                    class="inline-flex items-center justify-center rounded-lg bg-gray-100 px-5 py-3 text-sm font-semibold text-gray-700 shadow-sm hover:bg-gray-200 transition">
                      Back to Communities
                  </a>
              </div>
        </div>
    </x-slot>

    <div class="py-6">
        <div class="mx-auto max-w-4xl sm:px-6 lg:px-8">
            <div class="overflow-hidden rounded-2xl bg-white shadow">
                <div class="border-b border-gray-100 px-6 py-4">
                    <h3 class="text-lg font-bold text-gray-900">Edit Community Details</h3>
                    <p class="mt-1 text-sm text-gray-500">
                        Modify the information below and save your changes.
                    </p>
                </div>

                <form action="{{ route('communities.update', $community) }}" method="POST" class="space-y-6 px-6 py-6">
                    @csrf
                    @method('PUT')

                    <div class="grid grid-cols-1 gap-6 md:grid-cols-2">
                        <div class="md:col-span-2">
                            <label for="name" class="block text-sm font-medium text-gray-700">Community Name <span class="text-red-500">*</span></label>
                            <input type="text"
                                   name="name"
                                   id="name"
                                   value="{{ old('name', $community->name) }}"
                                   class="mt-2 block w-full rounded-lg border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500"
                                   placeholder="e.g. Kibera"
                                   required>
                            @error('name')
                                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                            @enderror
                        </div>

                        <div>
                            <label for="county" class="block text-sm font-medium text-gray-700">County</label>
                            <input type="text"
                                   name="county"
                                   id="county"
                                   value="{{ old('county', $community->county) }}"
                                   class="mt-2 block w-full rounded-lg border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500"
                                   placeholder="e.g. Nairobi">
                            @error('county')
                                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                            @enderror
                        </div>

                        <div>
                            <label for="sub_county" class="block text-sm font-medium text-gray-700">Sub County</label>
                            <input type="text"
                                   name="sub_county"
                                   id="sub_county"
                                   value="{{ old('sub_county', $community->sub_county) }}"
                                   class="mt-2 block w-full rounded-lg border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500"
                                   placeholder="e.g. Lang'ata">
                            @error('sub_county')
                                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                            @enderror
                        </div>

                        <div>
                            <label for="ward" class="block text-sm font-medium text-gray-700">Ward</label>
                            <input type="text"
                                   name="ward"
                                   id="ward"
                                   value="{{ old('ward', $community->ward) }}"
                                   class="mt-2 block w-full rounded-lg border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500"
                                   placeholder="e.g. Laini Saba">
                            @error('ward')
                                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                            @enderror
                        </div>

                        <div>
                            <label for="village" class="block text-sm font-medium text-gray-700">Village</label>
                            <input type="text"
                                   name="village"
                                   id="village"
                                   value="{{ old('village', $community->village) }}"
                                   class="mt-2 block w-full rounded-lg border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500"
                                   placeholder="e.g. Soweto East">
                            @error('village')
                                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                            @enderror
                        </div>

                        <div class="md:col-span-2">
                            <label for="description" class="block text-sm font-medium text-gray-700">Description</label>
                            <textarea name="description"
                                      id="description"
                                      rows="4"
                                      class="mt-2 block w-full rounded-lg border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500"
                                      placeholder="Optional notes about the community, outreach coverage, landmarks, or health priorities...">{{ old('description', $community->description) }}</textarea>
                            @error('description')
                                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                            @enderror
                        </div>
                    </div>

                    <div class="flex flex-col gap-3 border-t border-gray-100 pt-6 sm:flex-row">
                        <button type="submit"
                                class="inline-flex items-center justify-center rounded-lg bg-blue-600 px-6 py-3 text-sm font-semibold text-white shadow hover:bg-blue-700 transition">
                            Update Community
                        </button>

                        <a href="{{ route('communities.show', $community) }}"
                           class="inline-flex items-center justify-center rounded-lg bg-gray-100 px-6 py-3 text-sm font-semibold text-gray-700 hover:bg-gray-200 transition">
                            Cancel
                        </a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</x-app-layout>