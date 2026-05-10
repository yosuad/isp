<x-portal-layout>
    <x-slot name="header">
        Mi Portal
    </x-slot>

    <div class="page-body">

        @if($contract && $contract->signed_at)
            {{-- Ya firmó el contrato --}}
            <div class="dash-card">
                <div class="dash-card__header">
                    <span class="dash-card__month">Bienvenido, {{ $user->name }}</span>
                </div>
                <div class="dash-card__stats">
                    <div class="dash-card__stat">
                        <span class="dash-card__label">Contrato N°</span>
                        <span class="dash-card__number">{{ $contract->contract_number }}</span>
                    </div>
                    <div class="dash-card__stat">
                        <span class="dash-card__label">Firmado el</span>
                        <span class="dash-card__number">{{ \Carbon\Carbon::parse($contract->signed_at)->format('d/m/Y') }}</span>
                    </div>
                </div>
            </div>
        @else
            {{-- No ha firmado aún --}}
            <div class="dash-card">
                <div class="dash-card__header">
                    <span class="dash-card__month">Bienvenido, {{ $user->name }}</span>
                </div>
                <p style="margin: 1rem 0;">Para continuar debes firmar tu contrato de servicio.</p>
                <a href="{{ route('portal.contract') }}" class="btn-action btn-action--edit">
                    Firmar contrato
                </a>
            </div>
        @endif

    </div>
</x-portal-layout>