  <nav class="sidebar">

      <div class="sidebar-logo" onclick="location.href='dashboard.html'">
          <span class="sidebar-letter sidebar-letter-normal letter-o sidebar-letter-normal-o">O</span>
          <span class="sidebar-letter sidebar-letter-normal letter-c sidebar-letter-normal-c">C</span>
          <span class="sidebar-letter sidebar-letter-normal letter-a sidebar-letter-normal-a">A</span>
      </div>

      <!-- BOTÓN COLAPSAR -->
      <button class="sidebar-toggle" onclick="toggleSidebar()">
          <i data-lucide="chevrons-left"></i>
      </button>

      <h2 class="logo-text">MENÚ</h2>

      <!-- LINKS -->
      <a href="{{route('dashboard')}}" class="{{ request()->routeIs('dashboard') ? 'active' : '' }}">
          <i data-lucide="layout-dashboard"></i>
          <span class="text">Dashboard</span>
      </a>

      <a href="{{route('finder')}}" class="{{ request()->routeIs('finder') ? 'active' : '' }}">
          <i data-lucide="search"></i>
          <span class="text">Buscar cliente</span>
      </a>

    <div class="sidebar-group has-popover" id="group-config">

        <button class="sidebar-parent" onclick="toggleSidebarSubmenu(this)">
            <i data-lucide="settings"></i>
            <span class="text">Configuración</span>
            <i data-lucide="chevron-down" class="submenu-chevron"></i>
        </button>

        <!-- Submenú normal (expandido) -->
        <div class="sidebar-submenu">
            <a href="config-usuarios.html">
                <i data-lucide="users"></i>
                <span class="text">Usuarios</span>
            </a>

            <a href="{{route('buckets.index')}}">
                <i data-lucide="users"></i>
                <span class="text">Buckets</span>
            </a>

            <a href="config-permisos.html">
                <i data-lucide="shield"></i>
                <span class="text">Permisos</span>
            </a>

            <a href="config-tema.html">
                <i data-lucide="palette"></i>
                <span class="text">Tema</span>
            </a>
        </div>

    </div>

  </nav>