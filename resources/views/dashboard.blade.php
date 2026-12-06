<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Dashboard') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900">
                    <h3 class="text-2xl sm:text-3xl font-extrabold text-gray-900 tracking-tight leading-snug mb-4">
                        {{ __("Welcome to Real Estate Management System") }}
                    </h3>
                </div>
                <p class="text-base sm:text-lg text-gray-600 leading-relaxed break-words mb-8">
                     A secure, database-driven platform built with Laravel.<br>
                    Register or log in to publish property advertisements with images, pricing, location, and contact details,
                    browse listings shared by other users, and easily manage, update, or remove only the listings you own.
                </p>
            </div>
        </div>
    </div>
</x-app-layout>
