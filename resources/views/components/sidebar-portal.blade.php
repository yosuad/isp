<aside class="sidenav">
    <div class="sidenav__header">
        <img src="{{ asset('assets/img/logo.png') }}" alt="Logo" class="sidenav__logo">
        <span class="sidenav__title">Cable Net</span>
    </div>

    <div class="sidenav__collapse">
        <ul class="sidenav__nav">

            {{-- Mi Contrato --}}
            <li class="sidenav__item">
                <a class="sidenav__link" href="{{ route('portal.contract') }}">
                    <span class="sidenav__icon"><i data-lucide="file-text"></i></span>
                    <span class="sidenav__link-text">Mi Contrato</span>
                </a>
            </li>

            {{-- Cambiar contraseña --}}
            <li class="sidenav__item">
                <a class="sidenav__link" href="{{ route('portal.password') }}">
                    <span class="sidenav__icon"><i data-lucide="lock"></i></span>
                    <span class="sidenav__link-text">Cambiar contraseña</span>
                </a>
            </li>

        </ul>
    </div>
</aside>