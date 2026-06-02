<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            Dashboard User
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">

            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900">
                    <p>Selamat datang, {{ auth()->user()->name }}!</p>
                    <p>Email: {{ auth()->user()->email }}</p>
                    <p>Role: {{ auth()->user()->role }}</p>
                </div>
            </div>

            @if(auth()->user()->role === 'admin')
            <div class="mt-4">
                <a href="/admin" 
                   class="inline-block bg-blue-500 text-black px-4 py-2 rounded hover:bg-blue-600">
                   Go to Admin Panel
                </a>
            </div>
            @endif
        </div>
    </div>
</x-app-layout>
