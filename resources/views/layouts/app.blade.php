<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>{{ config('app.name', 'Laravel') }}</title>

    <style>
        [x-cloak] {
            display: none !important;
        }
    </style>

    <!-- Manual Asset Loading (Local/Production) -->
    @php
    $manifestPath = public_path('build/manifest.json');
    $manifest = file_exists($manifestPath) ? json_decode(file_get_contents($manifestPath), true) : null;
    @endphp
    @if($manifest)
    <link rel="stylesheet" href="{{ asset('build/' . $manifest['resources/css/app.css']['file']) }}">
    <script src="{{ asset('build/' . $manifest['resources/js/app.js']['file']) }}" defer></script>
    @else
    <!-- Fallback atau tampilkan error yang lebih sopan -->
    <link rel="stylesheet" href="{{ asset('css/app.css') }}">
    @endif
    @if(isset($manifest['resources/js/app.js']['css']))
    @foreach($manifest['resources/js/app.js']['css'] as $cssFile)
    <link rel="stylesheet" href="{{ asset('build/' . $cssFile) }}">
    @endforeach
    @endif

    <!-- Scripts -->
    <!-- @vite(['resources/css/app.css', 'resources/js/app.js'])
    @stack('styles') -->

</head>

<body class="font-sans antialiased">
    <div class="min-h-screen bg-gray-100 pt-16">
        @include('layouts.navigation')

        <!-- Page Heading -->
        @isset($header)
        <header class="bg-white shadow">
            <div class="max-w-full mx-auto py-6 px-4 sm:px-6 lg:px-8">
                {{ $header }}
            </div>
        </header>
        @endisset

        <!-- Page Content -->
        <main>
            {{ $slot }}
        </main>
    </div>

    <!-- Global Session Alerts -->
    <div id="session-alert-data" data-success="{{ session('success') }}" data-error="{{ session('error') }}" class="hidden"></div>
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const dataEl = document.getElementById('session-alert-data');
            const successMsg = dataEl.dataset.success;
            const errorMsg = dataEl.dataset.error;

            if (successMsg) {
                Swal.fire({
                    title: 'Success!',
                    text: successMsg,
                    icon: 'success',
                    timer: 3000,
                    showConfirmButton: false,
                    toast: true,
                    position: 'center'
                });
            }

            if (errorMsg) {
                Swal.fire({
                    title: 'Error!',
                    text: errorMsg,
                    icon: 'error',
                    confirmButtonColor: '#3085d6',
                });
            }
        });

        function confirmLogout() {
            Swal.fire({
                title: 'Logout Confirmation',
                text: "Are you sure you want to log out?",
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#d33',
                cancelButtonColor: '#3085d6',
                confirmButtonText: 'Yes, Logout',
                cancelButtonText: 'Cancel',
                reverseButtons: true
            }).then((result) => {
                if (result.isConfirmed) {
                    logoutUser();
                }
            });
        }

        function logoutUser() {
            const logoutForm = document.getElementById('logout-form');
            if (logoutForm) {
                logoutForm.submit();
            }
        }
    </script>

    @auth
    <script>
        // --- Auto Logout Extension ---
        (function() {
            let idleTimer;
            const idleTimeLimit = 30 * 60 * 1000; // 30 Minutes Inactivity

            function resetIdleTimer() {
                clearTimeout(idleTimer);
                idleTimer = setTimeout(triggerAutoLogout, idleTimeLimit);
            }

            function triggerAutoLogout() {
                Swal.fire({
                    title: 'Session Timeout',
                    text: 'You have been inactive for too long. Logging out for security...',
                    icon: 'info',
                    timer: 5000,
                    showConfirmButton: false,
                    allowOutsideClick: false,
                    allowEscapeKey: false
                }).then(() => {
                    logoutUser();
                });
            }

            // Inactivity Listeners
            window.onload = resetIdleTimer;
            document.onmousemove = resetIdleTimer;
            document.onkeypress = resetIdleTimer;
            document.onmousedown = resetIdleTimer;
            document.ontouchstart = resetIdleTimer;
            document.onclick = resetIdleTimer;
            document.onscroll = resetIdleTimer;

            // Initial Start
            resetIdleTimer();
        })();
    </script>
    @endauth

    @stack('scripts')
</body>

</html>