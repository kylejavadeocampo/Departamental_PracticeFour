<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">
            {{ __('Edit Inspection') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900 dark:text-gray-100">
                    <!-- CONTENT START -->
                    <form action="{{ route('muralinspection.update', $murals -> id) }}" method="POST">
                        @csrf
                        @method('PUT')
                        <x-input-label for="mural_id" :value="__('Mural ID')" />
                        <x-text-input name="mural_id" class="p-2 mt-1 w-full mb-5" type="string" :value="$murals -> mural_id" />

                        <x-input-label for="mural_name" :value="__('Mural Name')" />
                        <x-text-input name="mural_name" class="p-2 mt-1 w-full mb-5" type="string" :value="$murals -> mural_name" />

                        <x-input-label for="site_type" :value="__('Site Type')"/>
                        <select name="site_type" class="w-full mb-5 border-gray-300 dark:border-gray-700 dark:bg-gray-900 dark:text-gray-300 focus:border-indigo-500 dark:focus:border-indigo-600 focus:ring-indigo-500 dark:focus:ring-indigo-600 rounded-md shadow-sm">
                            <option value="">Select Site Type</option>
                            <option @selected($murals -> site_type == 'Park') value="Park">Park</option>
                            <option @selected($murals -> site_type == 'School') value="School">School</option>
                            <option @selected($murals -> site_type == 'Public Market') value="Public Market">Public Market</option>
                            <option @selected($murals -> site_type == 'Community Center') value="Community Center">Community Center</option>
                        </select>

                        <x-input-label for="inspection_date" :value="__('Inspection Date')"/>
                        <x-text-input name="inspection_date" class="p-2 mt-1 w-full mb-5" type="date" :value="$murals -> inspection_date" />

                        <x-input-label for="condition" :value="__('Condition')"/>
                        <select name="condition" class="w-full mb-5 border-gray-300 dark:border-gray-700 dark:bg-gray-900 dark:text-gray-300 focus:border-indigo-500 dark:focus:border-indigo-600 focus:ring-indigo-500 dark:focus:ring-indigo-600 rounded-md shadow-sm">
                            <option value="">Select Condition</option>
                            <option @selected($murals -> condition == 'Good') value="Good">Good</option>
                            <option @selected($murals -> condition == 'Faded') value="Faded">Faded</option>
                            <option @selected($murals -> condition == 'Peeling') value="Peeling">Peeling</option>
                            <option @selected($murals -> condition == 'Damaged') value="Damaged">Damaged</option>
                        </select>

                        <x-input-label for="affected_area_percent" :value="__('Affected Area(%)')"/>
                        <x-text-input name="affected_area_percent" class="p-2 mt-1 w-full mb-5" type="number" step="1" min="0" max="100" :value="$murals -> affected_area_percent" />

                        <x-input-label for="inspection_notes" :value="__('Inspection Notes')"/>
                        <textarea name="inspection_notes" class="p-2 mt-1 w-full mb-5 border-gray-300 dark:border-gray-700 dark:bg-gray-900 dark:text-gray-300 focus:border-indigo-500 dark:focus:border-indigo-600 focus:ring-indigo-500 dark:focus:ring-indigo-600 rounded-md shadow-sm">{{ $murals -> inspection_notes }}</textarea>

                        <hr class="mt-5 mb-5">
                        <x-primary-button class="mt-4">
                            {{ __('Edit') }}
                        </x-primary-button>
                    </form>
                    <!-- CONTENT END -->
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
