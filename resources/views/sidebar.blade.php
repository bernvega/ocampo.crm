    <aside class="sidebar" id="sidebar">
        <div class="sidebar-inner">
            <div class="sidebar-header">
                <div class="sidebar-logo">
                    <span class="sidebar-letter letter-o sidebar-letter-normal sidebar-letter-normal-o">O</span>
                    <span class="sidebar-letter letter-c sidebar-letter-normal sidebar-letter-normal-c">C</span>
                    <span class="sidebar-letter letter-a sidebar-letter-normal sidebar-letter-normal-a">A</span>
                </div>
            </div>
            <ul class="nav-menu">
                <li class="nav-item {{ request()->routeIs('dashboard') ? 'active' : '' }}" data-section="inicio">
                    <a href="{{route('dashboard')}}" class="nav-link" data-section="inicio">
                        <i data-lucide="layout-dashboard" class="nav-icon"></i>
                        <span class="nav-text">Dashboard</span>
                    </a>
                </li>

                <li class="nav-item {{ request()->routeIs('soporteoca.launch') ? 'active' : '' }}" data-section="soporteoca">
                    <a href="{{ route('soporteoca.launch') }}" class="nav-link" data-section="soporteoca">
                        <i data-lucide="life-buoy" class="nav-icon"></i>
                        <span class="nav-text">Soporte OCA</span>
                    </a>
                </li>

                <li class="nav-item {{ request()->routeIs('finder') ? 'active' : '' }}" data-section="finder">
                    <a href="{{route('finder')}}" class="nav-link" data-section="finder">
                        <i data-lucide="file-search-corner" class="nav-icon"></i>
                        <span class="nav-text">Buscar</span>
                    </a>
                </li>

                <li class="nav-item {{ request()->routeIs('blacklist.*') ? 'active' : '' }}" data-section="inicio">
                    <a href="{{route('blacklist.index')}}" class="nav-link" data-section="blacklist">
                        <i data-lucide="circle-minus" class="nav-icon"></i>
                        <span class="nav-text">Lista negra</span>
                    </a>
                </li>

                <div class="divider"></div>

                <li class="nav-item has-children {{ request()->routeIs('employees.*') ? 'open' : '' }}" data-section="empleados">
                    <div class="nav-link" data-toggle="submenu">
                        <i data-lucide="id-card" class="nav-icon"></i>
                        <span class="nav-text">Empleados</span>
                        <span class="chevron"><i data-lucide="chevron-right" class="nav-icon"></i></span>
                    </div>
                    <ul class="submenu">
                        <li>
                            <a href="{{route('employees.index')}}" class="submenu-link {{ request()->routeIs('employees.index') ? 'active' : '' }}" data-section="employees-list">
                                <i data-lucide="wallet-cards" class="nav-icon"></i>
                                <span>Directorio</span>
                            </a>
                        </li>
                        <li>
                            <a href="{{route('employees.create')}}" class="submenu-link {{ request()->routeIs('employees.create') ? 'active' : '' }}" data-section="employees-create">
                                <i data-lucide="credit-card-plus" class="nav-icon"></i>
                                <span>Nuevo empleado</span>
                            </a>
                        </li>
                    </ul>
                </li>

                <li class="nav-item has-children {{ request()->routeIs('users.*') || request()->routeIs('roles.*') ? 'open' : '' }}" data-section="usuarios">
                    <div class="nav-link" data-toggle="submenu">
                        <i data-lucide="users-round" class="nav-icon"></i>
                        <span class="nav-text">Usuarios</span>
                        <span class="chevron"><i data-lucide="chevron-right" class="nav-icon"></i></span>
                    </div>
                    <ul class="submenu">
                        <li>
                            <a href="{{route('users.index')}}" class="submenu-link {{ request()->routeIs('users.*') ? 'active' : '' }}" data-section="lista-usuarios">
                                <i data-lucide="list" class="nav-icon"></i>
                                <span>Lista usuarios</span>
                            </a>
                        </li>
                        <li>
                            <a href="{{route('roles.index')}}" class="submenu-link {{ request()->routeIs('roles.*') ? 'active' : '' }}" data-section="roles">
                                <i data-lucide="user-round-key" class="nav-icon"></i>
                                <span>Roles y permisos</span>
                            </a>
                        </li>
                    </ul>
                </li>

                <li class="nav-item has-children {{ request()->routeIs('buckets.*') || request()->routeIs('telephony-servers') || request()->routeIs('telephony-servers.*') ? 'open' : '' }}" data-section="config">
                    <div class="nav-link" data-toggle="submenu">
                        <i data-lucide="settings" class="nav-icon"></i>
                        <span class="nav-text">Configuración</span>
                        <span class="chevron"><i data-lucide="chevron-right" class="nav-icon"></i></span>
                    </div>
                    <ul class="submenu">
                        <li>
                            <a href="{{route('buckets.index')}}" class="submenu-link {{ request()->routeIs('buckets.*') ? 'active' : '' }}" data-section="buckets">
                                <i data-lucide="blocks" class="nav-icon"></i>
                                <span>Portafolios</span>
                            </a>
                        </li>
                        <li>
                            <a href="{{route('telephony-servers')}}" class="submenu-link {{ request()->routeIs('telephony-servers') || request()->routeIs('telephony-servers.*') ? 'active' : '' }}" data-section="permissions">
                                <i data-lucide="server" class="nav-icon"></i>
                                <span>Servidores</span>
                            </a>
                        </li>
                    </ul>
                </li>


            </ul>
        </div>
    </aside>
