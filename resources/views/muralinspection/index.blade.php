<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">
            {{ __('Mural Inspections') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900 dark:text-gray-100">
                    <!-- CONTENT START -->
                    <div class="flex justify-between item-center">
                        <h3>Row count: {{ $murals->count() }}</h3>

                        <div class="grid grid-rows-2 place-items-center">
                            <a href="{{ route('muralinspection.create') }}">
                                <x-primary-button>
                                    {{ __('Create New Inspection')}}
                                </x-primary-button>
                            </a>
                            <a href="{{ route('reports.exportpdf') }}" class="mt-2">
                                <x-primary-button>
                                    {{ __('Export to PDF')}}
                                </x-primary-button>
                            </a>
                        </div>
                    </div>

                    <hr class="mt-5 mb-5">

                    <div class="w-full border-gray-300 dark:border-gray-700 dark:bg-gray-900 dark:text-gray-300 focus:border-indigo-500 dark:focus:border-indigo-600 focus:ring-indigo-500 dark:focus:ring-indigo-600 rounded-sm shadow-sm">
                        <table class="w-full">
                            <thead class="justify-between item-center" >
                                <tr class="justify-between item-center">
                                    <th>id</th>
                                    <th>Mural Code</th>
                                    <th>Mural Name</th>
                                    <th>Site Type</th>
                                    <th>Inspection Date</th>
                                    <th>Condition</th>
                                    <th>Affected Area(%)</th>
                                    <th>Expected Priority</th>
                                    <th>Action</th>
                                </tr>
                            </thead>
                            <tbody class="bg-gray-700 text-center">
                                @forelse ($murals as $mural)
                                    <tr>
                                        <td class="p-2">{{ $mural -> id }}</td>
                                        <td class="p-2">{{ $mural -> mural_id }}</td>
                                        <td class="p-2">{{ $mural -> mural_name }}</td>
                                        <td class="p-2">{{ $mural -> site_type }}</td>
                                        <td class="p-2">{{ $mural -> inspection_date }}</td>
                                        <td class="p-2">{{ $mural -> condition }}</td>
                                        <td class="p-2">{{ $mural -> affected_area_percent }}%</td>
                                        <td class="p-2">{{ $mural -> follow_up_priority }}</td>
                                        <td class="p-2 flex gap-5">
                                            <a class="hover:underline text-yellow-400" href="{{ route('muralinspection.show', $mural -> id) }}">
                                                View
                                            </a>
                                            <a class="hover:underline text-green-400" href="{{ route('muralinspection.edit', $mural -> id) }}">
                                                Edit
                                            </a>
                                            <form action="{{ route('muralinspection.destroy', $mural -> id) }}" method="POST">
                                                @csrf
                                                @method('DELETE')
                                                <a class="hover:underline text-red-400">
                                                    <button type="submit" onclick="return confirm('Are you sure you would like to delete this?')" class="bg-transparent hover:underline text-red-400">
                                                        Delete
                                                    </button>
                                                </a>
                                            </form>
                                        </td>
                                    </tr>
                                @empty
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                    <!-- CONTENT END -->
                </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
