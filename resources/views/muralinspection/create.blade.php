<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">
            {{ __('Create Inspection') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900 dark:text-gray-100">
                    <!-- CONTENT START -->
                    <form action="{{ route('muralinspection.store') }}" method="POST">
                        @csrf
                        @method('POST')

                        @if ($errors -> any())
                            @foreach ($errors -> all() as $error)
                                <p>{{ $error }}</p>
                            @endforeach
                        @endif

                        <x-input-label for="mural_id" :value="__('Mural ID')" />
                        <x-text-input name="mural_id" class="p-2 mt-1 w-full mb-5" type="string"/>

                        <x-input-label for="mural_name" :value="__('Mural Name')" />
                        <x-text-input name="mural_name" class="p-2 mt-1 w-full mb-5" type="string"/>

                        <x-input-label for="site_type" :value="__('Site Type')"/>
                        <select name="site_type" class="w-full mb-5 border-gray-300 dark:border-gray-700 dark:bg-gray-900 dark:text-gray-300 focus:border-indigo-500 dark:focus:border-indigo-600 focus:ring-indigo-500 dark:focus:ring-indigo-600 rounded-md shadow-sm">
                            <option value="">Select Site Type</option>
                            <option value="Park">Park</option>
                            <option value="School">School</option>
                            <option value="Public Market">Public Market</option>
                            <option value="Community Center">Community Center</option>
                        </select>

                        <x-input-label for="inspection_date" :value="__('Inspection Date')"/>
                        <x-text-input name="inspection_date" class="p-2 mt-1 w-full mb-5" type="date"/>

                        <x-input-label for="condition" :value="__('Condition')"/>
                        <select name="condition" class="w-full mb-5 border-gray-300 dark:border-gray-700 dark:bg-gray-900 dark:text-gray-300 focus:border-indigo-500 dark:focus:border-indigo-600 focus:ring-indigo-500 dark:focus:ring-indigo-600 rounded-md shadow-sm">
                            <option value="">Select Condition</option>
                            <option value="Good">Good</option>
                            <option value="Faded">Faded</option>
                            <option value="Peeling">Peeling</option>
                            <option value="Damaged">Damaged</option>
                        </select>

                        <x-input-label for="affected_area_percent" :value="__('Affected Area(%)')"/>
                        <x-text-input name="affected_area_percent" class="p-2 mt-1 w-full mb-5" type="number" step="1" min="0" max="100"/>

                        <x-input-label for="inspection_notes" :value="__('Inspection Notes')"/>
                        <textarea name="inspection_notes" class="p-2 mt-1 w-full mb-5 border-gray-300 dark:border-gray-700 dark:bg-gray-900 dark:text-gray-300 focus:border-indigo-500 dark:focus:border-indigo-600 focus:ring-indigo-500 dark:focus:ring-indigo-600 rounded-md shadow-sm"></textarea>

                        <hr class="mt-5 mb-5">

                        <x-primary-button class="mt-4">
                            {{ __('Submit') }}
                        </x-primary-button>
                    </form>
                    <!-- CONTENT END -->
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
