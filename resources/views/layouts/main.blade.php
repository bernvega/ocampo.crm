<!DOCTYPE html>
<html lang="es" class="sidebar-ready">

<head>

    <style>
    html:not(.sidebar-ready) *,
    html:not(.sidebar-ready) *::before,
    html:not(.sidebar-ready) *::after {
        transition: none !important;
    }
    </style>

    <script>
    (function() {
        try {
            if (localStorage.getItem("sidebar-colapsado") === "1") {
                document.documentElement.classList.add(
                    "sidebar-precolapsado",
                    "sidebar-colapsado"
                );
            }
        } catch (e) {}
    })();
    </script>

    <meta charset="UTF-8">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ config('app.name', 'Ocampo Cano CRM') }}</title>

    <!-- Google Font -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">

    <script src="https://cdn.jsdelivr.net/npm/apexcharts"></script>

    <!-- Scripts -->
    @vite(['resources/css/app.css'])

</head>

<body>

    <!-- ================= TOPBAR ================= -->

    <div class="modal hidden">
      <div class="modal-box" id="modal-container">

      </div>
    </div>

    <div class="app-container">

        @include('header')
        @include('sidebar')

    <!-- ================= EXPEDIENTES ================= -->
    <div id="expedientesGlobal" class="expedientes global hidden">
        <div id="expTabs" class="exp-tabs"></div>
        <div id="expContenido" class="exp-contenido"></div>
    </div>

    <!-- ================= LAYOUT ================= -->
    <div class="container">

        <!-- SIDEBAR -->
        <!-- CONTENIDO -->
        <main class="main page">

            <!-- GRÁFICAS -->
                @yield('content')

        </main>
    </div>

    <x-oca-loader-component></x-oca-loader-component>

    <x-oca-modal-dialog></x-oca-modal-dialog>

    @vite(['resources/js/app.js', 'resources/js/layout.js'])

</div>    
    <script>

        function scrollTabs(amount) {
            const container = document.getElementById("expedientesGlobal");
            if (!container) return;

            container.scrollBy({
                left: amount,
                behavior: "smooth"
            });
        }


      function refrescarGraficas() {
        if (window.ApexCharts) {
            ApexCharts.exec('all', 'resize');
        }
      }

    </script>

    <!-- ================= SCRIPTS ================= -->

    <script src="https://unpkg.com/lucide@latest"></script>
    <script>
        lucide.createIcons();
        const headerdropdowns = document.querySelectorAll('.button-dropdown-container');

        function closeAllDropdownMenus(e) {
            headerdropdowns.forEach((dropdown) => {
                if (!dropdown.contains(e.target)) {
                    dropdown.open = false;
                }
            });
        }

        document.addEventListener('click', closeAllDropdownMenus);

    </script>

    @yield('scripts')


</body>

</html>