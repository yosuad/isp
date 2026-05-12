<aside class="sidenav">
    <div class="sidenav__header">
        <img src="{{ asset('assets/img/logo.png') }}" alt="Logo" class="sidenav__logo">
        <span class="sidenav__title">Cable Net</span>
    </div>

    <div class="sidenav__collapse">
        <ul class="sidenav__nav">

            <!-- Dashboard -->
            <li class="sidenav__item">
                <a class="sidenav__link" href="{{ route('dashboard') }}">
                    <span class="sidenav__icon"><i data-lucide="layout-dashboard"></i></span>
                    <span class="sidenav__link-text">Dashboard</span>
                </a>
            </li>


            <!-- descartados -->
            <li class="sidenav__item">
                <a class="sidenav__link" href="{{ route('discarded.index') }}">
                    <span class="sidenav__icon"><i data-lucide="user-x"></i></span>
                    <span class="sidenav__link-text">Descartados</span>
                </a>
            </li>


            <!-- Preinscritos -->
            <li class="sidenav__item">
                <a class="sidenav__link" href="{{ route('preregistration.index') }}">
                    <span class="sidenav__icon"><i data-lucide="user-plus"></i></span>
                    <span class="sidenav__link-text">Preinscritos</span>
                </a>
            </li>


            <!-- Pendientes -->
            <li class="sidenav__item">
                <a class="sidenav__link" href="{{ route('pending.index') }}">
                    <span class="sidenav__icon"><i data-lucide="clock"></i></span>
                    <span class="sidenav__link-text">Pendientes</span>
                </a>
            </li>

            <!-- Clientes -->
            <li class="sidenav__item">
                <a class="sidenav__link" href="{{ route('clients.index') }}">
                    <span class="sidenav__icon"><i data-lucide="users"></i></span>
                    <span class="sidenav__link-text">Clientes</span>
                </a>
            </li>

            <!-- facturación -->
            <li class="sidenav__item">
                <a class="sidenav__link" href="{{ route('clients.index') }}">
                    <span class="sidenav__icon">
                        <i data-lucide="receipt"></i>
                    </span>
                    <span class="sidenav__link-text">Facturación</span>
                </a>
            </li>

            <!-- Administradores -->
            <li class="sidenav__item">
                <a class="sidenav__link" href="#">
                    <span class="sidenav__icon"><i data-lucide="shield-check"></i></span>
                    <span class="sidenav__link-text">Administradores</span>
                </a>
            </li>

            <!-- Roles -->
            <li class="sidenav__item">
                <a class="sidenav__link" href="#">
                    <span class="sidenav__icon"><i data-lucide="key-round"></i></span>
                    <span class="sidenav__link-text">Roles y Permisos</span>
                </a>
            </li>


        </ul>
    </div>
</aside>
