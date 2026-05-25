<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <title>{{ config('app.name', 'VowSpace') }} - @yield('title', 'Dashboard')</title>

        <link rel="preconnect" href="https://fonts.bunny.net">
        <link href="https://fonts.bunny.net/css?family=figtree:400,500,600,700&display=swap" rel="stylesheet" />

        @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>
    <body class="font-sans antialiased">
        <div class="min-h-screen bg-gray-50" x-data="{ sidebarOpen: false }">
            @include('layouts.sidebar')

            <div class="lg:pl-72">
                @include('layouts.navigation')

                @if(isset($header))
                    <div class="bg-white border-b border-gray-200">
                        <div class="py-4 px-4 sm:px-6 lg:px-8">
                            {{ $header }}
                        </div>
                    </div>
                @endif

                <main class="py-8 px-4 sm:px-6 lg:px-8">
                    {{ $slot }}
                </main>
            </div>
        </div>

        <!-- Toast notifications -->
        <div x-data="toastManager"
             @if(session('success'))
                 x-init="$nextTick(() => add('success', '{{ str_replace("'", "\u0027", session('success')) }}'))"
             @elseif(session('error'))
                 x-init="$nextTick(() => add('error', '{{ str_replace("'", "\u0027", session('error')) }}'))"
             @endif
             @toast.window="add($event.detail.type, $event.detail.message)"
             class="fixed top-4 right-4 z-[60] space-y-2 pointer-events-none">
            <template x-for="toast in toasts" :key="toast.id">
                <div x-show="true"
                     x-transition:enter="transition ease-out duration-300"
                     x-transition:enter-start="opacity-0 translate-x-4"
                     x-transition:enter-end="opacity-100 translate-x-0"
                     x-transition:leave="transition ease-in duration-200"
                     x-transition:leave-start="opacity-100 translate-x-0"
                     x-transition:leave-end="opacity-0 translate-x-4"
                     :class="toast.type === 'error' ? 'bg-red-600' : 'bg-emerald-600'"
                     class="px-5 py-3 text-white text-sm font-medium rounded-xl shadow-lg flex items-center gap-3 min-w-[280px] max-w-sm pointer-events-auto">
                    <span x-text="toast.message"></span>
                    <button @click="remove(toast.id)" class="ml-auto shrink-0 opacity-70 hover:opacity-100">
                        <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12" /></svg>
                    </button>
                </div>
            </template>
        </div>

        @stack('scripts')
    </body>
</html>
