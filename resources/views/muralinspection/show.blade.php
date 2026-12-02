<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">
            {{ __('Show Inspection') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900 dark:text-gray-100">
                    <!-- CONTENT START -->
                    <x-input-label for="mural_id" :value="__('Mural ID')" />
                    <x-text-input name="mural_id" class="p-2 mt-1 w-full mb-5" type="string" :value="$murals -> mural_id" readonly/>

                    <x-input-label for="mural_name" :value="__('Mural Name')" />
                    <x-text-input name="mural_name" class="p-2 mt-1 w-full mb-5" type="string" :value="$murals -> mural_name" readonly/>

                    <x-input-label for="site_type" :value="__('Site Type')"/>
                    <x-text-input name="site_type" class="p-2 mt-1 w-full mb-5" type="string" :value="$murals -> site_type" readonly/>
                    
                    <x-input-label for="inspection_date" :value="__('Inspection Date')"/>
                    <x-text-input name="inspection_date" class="p-2 mt-1 w-full mb-5" type="date" :value="$murals -> inspection_date" readonly/>

                    <x-input-label for="condition" :value="__('Condition')"/>
                    <x-text-input name="condition" class="p-2 mt-1 w-full mb-5" type="string" :value="$murals -> condition" readonly/>

                    <x-input-label for="affected_area_percent" :value="__('Affected Area(%)')"/>
                    <x-text-input name="affected_area_percent" class="p-2 mt-1 w-full mb-5" type="number" step="1" min="0" max="100" :value="$murals -> affected_area_percent" readonly/>

                    <x-input-label for="inspection_notes" :value="__('Inspection Notes')"/>
                    <textarea name="inspection_notes" class="p-2 mt-1 w-full mb-5 border-gray-300 dark:border-gray-700 dark:bg-gray-900 dark:text-gray-300 focus:border-indigo-500 dark:focus:border-indigo-600 focus:ring-indigo-500 dark:focus:ring-indigo-600 rounded-md shadow-sm" readonly>{{ $murals -> inspection_notes }}</textarea>
                
                    <x-input-label for="follow_up_priority" :value="__('Follow Up Priority')"/>
                    <x-text-input name="follow_up_priority" class="p-2 mt-1 w-full mb-5" type="string" :value="$murals -> follow_up_priority" readonly/>

                    <hr class="mt-5 mb-5">
                    <a class="hover:underline text-yellow-400 " href="{{ route('muralinspection.index')}}">
                        Return
                    </a>
                    <!-- CONTENT END -->
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
