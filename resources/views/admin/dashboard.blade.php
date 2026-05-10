<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            Dashboard
        </h2>
    </x-slot>

    <div class="page-body">
        <div class="dashboard-grid">

            {{-- Tarjeta 1: Clientes generales --}}
            <a href="#" class="dash-card dash-card--no-border">
                <div class="dash-card__top">
                    <div class="dash-card__icon">
                        <i data-lucide="users"></i>
                    </div>
                    <div class="dash-card__number">{{ $clientesGenerales }}</div>
                </div>
                <div class="dash-card__label">Clientes generales</div>
            </a>

            {{-- Tarjeta 2: Clientes activos --}}
            <a href="#" class="dash-card dash-card--no-border">
                <div class="dash-card__top">
                    <div class="dash-card__icon">
                        <i data-lucide="user-check"></i>
                    </div>
                    <div class="dash-card__number">{{ $clientesActivos }}</div>
                </div>
                <div class="dash-card__label">Clientes activos</div>
            </a>

            {{-- Tarjeta 3: Pendientes --}}
            <a href="{{ route('pending.index') }}" class="dash-card dash-card--no-border">
                <div class="dash-card__top">
                    <div class="dash-card__icon">
                        <i data-lucide="clock"></i>
                    </div>
                    <div class="dash-card__number">{{ $pendientes }}</div>
                </div>
                <div class="dash-card__label">Pendientes</div>
            </a>

            {{-- Tarjeta 4: Resumen del mes --}}
            <div class="dash-card dash-card--wide">
                <div class="dash-card__header">
                    <form method="GET" action="{{ route('dashboard') }}" class="dash-card__filter">
                        <input type="month" name="mes" class="form-group__input" value="{{ $mesSeleccionado }}">
                        <button type="submit" class="btn-action btn-action--edit">Filtrar</button>
                    </form>

                </div>
                <div class="dash-card__stats">
                    <div class="dash-card__stat">
                        <a href="{{ route('reports.index') }}?tipo=preinscrito&desde={{ $mesSeleccionado }}-01&hasta={{ \Carbon\Carbon::parse($mesSeleccionado)->endOfMonth()->format('Y-m-d') }}"
                            class="dash-card__stat-link">
                            <span class="dash-card__number">{{ $preinscritos }}</span>
                            <span class="dash-card__label">Preinscritos</span>
                        </a>
                    </div>
                    <div class="dash-card__stat">
                        <a href="{{ route('reports.index') }}?tipo=activo&desde={{ $mesSeleccionado }}-01&hasta={{ \Carbon\Carbon::parse($mesSeleccionado)->endOfMonth()->format('Y-m-d') }}"
                            class="dash-card__stat-link">
                            <span class="dash-card__number">{{ $nuevosEsteMes }}</span>
                            <span class="dash-card__label">Instalados</span>
                        </a>
                    </div>
                    <div class="dash-card__stat">
                        <a href="{{ route('reports.index') }}?tipo=retirado&desde={{ $mesSeleccionado }}-01&hasta={{ \Carbon\Carbon::parse($mesSeleccionado)->endOfMonth()->format('Y-m-d') }}"
                            class="dash-card__stat-link">
                            <span class="dash-card__number">{{ $retiradosEsteMes }}</span>
                            <span class="dash-card__label">Retirados</span>
                        </a>
                    </div>
                </div>
            </div>

        </div>
    </div>
</x-app-layout>
