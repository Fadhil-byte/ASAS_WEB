<x-app-layout>
    <x-slot name="header">
        <h2 class="text-3xl font-extrabold text-blue-600 leading-tight text-center">
            {{ __('Dashboard') }}
        </h2>
    </x-slot>

    <div class="py-16 bg-gradient-to-r from-blue-500 to-blue-700">
        <div class="max-w-6xl mx-auto px-6 lg:px-8">
            <div class="bg-white shadow-lg rounded-xl overflow-hidden">
                <div class="p-8 text-center">
                    <h3 class="text-2xl font-bold text-gray-800 mb-4">Welcome Back!</h3>
                    <p class="text-gray-600">{{ __("You're logged in!") }}</p>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
