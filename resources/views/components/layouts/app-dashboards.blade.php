<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="icon" type="image/png" href="{{ asset('assets-logo/web.png') }}">
    <title>Dashboard</title>

    @vite('resources/css/app.css')
    @vite('resources/js/app.js')

    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">


    <style>
        .chart-container {
            height: 250px;
        }

        [x-cloak] {
            display: none !important;
        }
    </style>


</head>

<body class="bg-gray-100 font-sans"
    x-data="{ isSidebarOpen: window.innerWidth >= 768, isProfileOpen: false, isMasterMenuOpen: false, isContentMenuOpen: false }"
    @click.away="isProfileOpen = false">
    <div class="flex h-screen overflow-hidden">
        <!-- Sidebar -->
        <x-layout.sidebar-dash />


        <div class="flex-1 overflow-auto transition-all duration-300" :class="isSidebarOpen ? 'ml-64' : 'ml-20'">
            <!-- Header -->
            <x-layout.nav-dash />

            <!-- Main Content -->
            <main class="p-6">
                {{ $slot }}
            </main>

           <footer class=" p-4 border-t border-gray-200 text-sm text-gray-500 bg-white fixed bottom-0 w-full">
                © {{ date('Y') }} RSIGM Sultan Agung - Versi {{ config('app.version', '1.0.0') }}
            </footer>
        </div>
    </div>
    <script>
        @if (session('success'))
            // Menunggu seluruh halaman siap, lalu mengirim sinyal 'swal:success'
            document.addEventListener('DOMContentLoaded', () => {
                window.dispatchEvent(new CustomEvent('swal:success', {
                    detail: {
                        title: 'Berhasil!',
                        text: "{{ session('success') }}"
                    }
                }));
            });
        @endif

        @if (session('error'))
            document.addEventListener('DOMContentLoaded', () => {
                window.dispatchEvent(new CustomEvent('swal:error', {
                    detail: {
                        title: 'Gagal!',
                        text: "{{ session('error') }}"
                    }
                }));
            });
        @endif



    </script>


</body>

</html>