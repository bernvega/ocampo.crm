<x-app-layout>


    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">
            Servicios de dictámen
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="mb-4 flex justify-start">
                <form method="post" action="{{ route('qualifyservices.qualify') }}" class="mt-6 space-y-6">
                    @csrf
                    
                    <div class="flex items-center gap-4">
                        <x-oca-primary-button id="saveBtn">{{ __('Process') }}</x-oca-primary-button>
                        <x-nav-link-secondary-button :href="route('buckets.index')">{{ __('Cancel') }}</x-nav-link-secondary-button>

                    </div>
                </form>
            </div>
            <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900 dark:text-gray-100">
                </div>
            </div>
        </div>
    </div>

</x-app-layout>
