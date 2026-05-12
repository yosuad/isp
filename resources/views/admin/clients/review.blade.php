<x-app-layout>
    <x-slot name="header">
        Revisión de cliente
    </x-slot>

    @if (session('success'))
        <script>
            document.addEventListener('DOMContentLoaded', () => {
                Swal.fire({
                    icon: 'success',
                    title: '¡Listo!',
                    text: "{{ session('success') }}",
                    confirmButtonColor: '#0064B2',
                });
            });
        </script>
    @endif

    @if ($errors->any())
        <script>
            document.addEventListener('DOMContentLoaded', () => {
                Swal.fire({
                    icon: 'error',
                    title: 'Error',
                    html: "{!! implode('<br>', $errors->all()) !!}",
                    confirmButtonColor: '#0064B2',
                });
            });
        </script>
    @endif

    @php $user = $userService->user; @endphp

    {{-- BLOQUE 1: Datos del cliente (solo lectura) --}}
    <div class="form-section">
        <h3 class="form-section__title">Datos del cliente</h3>
        <div class="form-grid">

            <div class="form-group">
                <label class="form-group__label">Nombre completo</label>
                <input type="text" class="form-group__input" value="{{ $user->name }}" disabled>
            </div>

            <div class="form-group">
                <label class="form-group__label">Tipo de documento</label>
                <input type="text" class="form-group__input" value="{{ $user->document_type }}" disabled>
            </div>

            <div class="form-group">
                <label class="form-group__label">Número de documento</label>
                <input type="text" class="form-group__input" value="{{ $user->document_number }}" disabled>
            </div>

            <div class="form-group">
                <label class="form-group__label">Celular</label>
                <input type="text" class="form-group__input" value="{{ $user->mobile }}" disabled>
            </div>

            <div class="form-group">
                <label class="form-group__label">Teléfono</label>
                <input type="text" class="form-group__input" value="{{ $user->phone ?? 'N/A' }}" disabled>
            </div>

            <div class="form-group">
                <label class="form-group__label">Correo electrónico</label>
                <input type="text" class="form-group__input" value="{{ $user->email }}" disabled>
            </div>

        </div>
    </div>

    {{-- BLOQUE 2: Datos del servicio (acordeón) --}}
    <div class="form-section" x-data="{ abierto: false }">
        <h3 class="form-section__title accordion__trigger" @click="abierto = !abierto">
            Datos del servicio
            <span x-text="abierto ? '▲' : '▼'" class="accordion__icon"></span>
        </h3>

        <div class="form-grid" x-show="abierto" x-transition>

            <div class="form-group">
                <label class="form-group__label">Fecha de instalación</label>
                <input type="text" class="form-group__input"
                    value="{{ $userService->activated_at ? \Carbon\Carbon::parse($userService->activated_at)->format('d/m/Y') : 'Sin fecha' }}"
                    disabled>
            </div>

            <div class="form-group">
                <label class="form-group__label">Dirección</label>
                <input type="text" class="form-group__input" value="{{ $userService->address ?? 'N/A' }}" disabled>
            </div>

            <div class="form-group">
                <label class="form-group__label">Barrio</label>
                <input type="text" class="form-group__input" value="{{ $userService->neighborhood ?? 'N/A' }}"
                    disabled>
            </div>

            <div class="form-group">
                <label class="form-group__label">Estrato</label>
                <input type="text" class="form-group__input" value="{{ $userService->stratum ?? 'N/A' }}" disabled>
            </div>

            <div class="form-group">
                <label class="form-group__label">Servicio</label>
                <input type="text" class="form-group__input" value="{{ $userService->service->name ?? 'N/A' }}"
                    disabled>
            </div>

            <div class="form-group">
                <label class="form-group__label">Precio</label>
                <input type="text" class="form-group__input"
                    value="{{ $userService->servicePrice ? ($userService->servicePrice->price == 0 ? 'Cortesía (sin costo)' : '$' . number_format($userService->servicePrice->price, 0, ',', '.')) : 'N/A' }}"
                    disabled>
            </div>

            <div class="form-group">
                <label class="form-group__label">Estado del servicio</label>
                <input type="text" class="form-group__input" value="{{ ucfirst($userService->service_status) }}"
                    disabled>
            </div>

            <div class="form-group">
                <label class="form-group__label">Horario preferido</label>
                <input type="text" class="form-group__input"
                    value="{{ $userService->visit_schedule == 'am' ? '7 am a 12 pm' : ($userService->visit_schedule == 'pm' ? '12 pm a 4 pm' : 'No especificado') }}"
                    disabled>
            </div>

            <div class="form-group">
                <label class="form-group__label">Número de contrato</label>
                <input type="text" class="form-group__input"
                    value="{{ $userService->contract->contract_number ?? 'Sin contrato' }}" disabled>
            </div>

        </div>
    </div>

    {{-- BLOQUE 3: Equipos (acordeón) --}}
    <div class="form-section" x-data="{ abierto: false }">
        <h3 class="form-section__title accordion__trigger" @click="abierto = !abierto">
            Equipos asignados
            <span x-text="abierto ? '▲' : '▼'" class="accordion__icon"></span>
        </h3>

        <div class="form-grid" x-show="abierto" x-transition>

            <div class="form-group">
                <label class="form-group__label">Tipo de equipo</label>
                <input type="text" class="form-group__input"
                    value="{{ $equipment ? ucfirst($equipment->type) : 'Sin equipo' }}" disabled>
            </div>

            <div class="form-group">
                <label class="form-group__label">Serial</label>
                <input type="text" class="form-group__input" value="{{ $equipment->serial ?? 'Sin serial' }}"
                    disabled>
            </div>

        </div>
    </div>

    {{-- BLOQUE 4: Historial de visitas --}}
    <div class="form-section">
        <h3 class="form-section__title">Historial de visitas</h3>
        <div class="table-container">
            <table class="data-table">
                <thead>
                    <tr>
                        <th>Fecha</th>
                        <th>Hora</th>
                        <th>Tipo</th>
                        <th>Estado</th>
                        <th>Técnicos</th>
                        <th>Nota</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($historial as $visita)
                        <tr>
                            <td>{{ $visita->visit_date ? \Carbon\Carbon::parse($visita->visit_date)->format('d/m/Y') : 'Sin fecha' }}
                            </td>
                            <td>{{ $visita->visit_time_start ? \Carbon\Carbon::parse($visita->visit_time_start)->format('h:i a') : 'Sin hora' }}
                            </td>
                            <td>{{ ucfirst($visita->type) }}</td>
                            <td>{{ ucfirst(str_replace('_', ' ', $visita->request_status)) }}</td>
                            <td>
                                @if ($visita->technicians->isNotEmpty())
                                    {{ $visita->technicians->pluck('name')->join(', ') }}
                                @else
                                    Sin técnico
                                @endif
                            </td>
                            <td>{{ $visita->note ?? 'Sin nota' }}</td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="text-center">Sin historial de visitas.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    {{-- BLOQUE 5: Nueva solicitud --}}
    <form id="form-nueva-solicitud" method="POST" action="{{ route('clients.request', $user->id) }}">
        @csrf

        <div class="form-section">
            <h3 class="form-section__title">Nueva solicitud</h3>
            <div class="form-grid">

                <div class="form-group">
                    <label for="type" class="form-group__label">Tipo de solicitud</label>
                    <select id="type" name="type" class="form-group__input" required>
                        <option value="" disabled selected>Seleccione una opción</option>
                        <option value="revision">Revisión</option>
                        <option value="traslado">Traslado</option>
                        <option value="corte">Corte</option>
                        <option value="reinstalacion">Reinstalación</option>
                    </select>
                </div>

                <div class="form-group">
                    <label for="visit_date" class="form-group__label">Fecha de visita</label>
                    <input type="date" id="visit_date" name="visit_date" class="form-group__input">
                </div>

                <div class="form-group">
                    <label for="visit_time_start" class="form-group__label">Hora de visita</label>
                    <input type="time" id="visit_time_start" name="visit_time_start" class="form-group__input">
                </div>

                <div class="form-group">
                    <label for="note" class="form-group__label">Nota</label>
                    <textarea id="note" name="note" class="form-group__input" rows="3"
                        placeholder="Describa el motivo de la solicitud..."></textarea>
                </div>

            </div>
        </div>

        <div class="form-actions">
            <button type="submit" class="btn-action btn-action--edit">
                <i data-lucide="plus"></i> Crear solicitud
            </button>
        </div>

    </form>

</x-app-layout>
