<x-app-layout>
    <x-slot name="header">
        Editar solicitud
    </x-slot>

    @if (session('success'))
        <script>
            document.addEventListener('DOMContentLoaded', () => {
                Swal.fire({
                    icon: 'success',
                    title: '¡Guardado!',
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
                    title: 'Error al guardar',
                    html: "{!! implode('<br>', $errors->all()) !!}",
                    confirmButtonColor: '#0064B2',
                });
            });
        </script>
    @endif

    @php
        $userService = $serviceRequest->userService;
        $user        = $userService->user;
        $historial   = $userService
            ->serviceRequests()
            ->where('id', '!=', $serviceRequest->id)
            ->where('request_status', 'cancelado')
            ->orderBy('created_at', 'desc')
            ->get();
    @endphp

    <form id="form-pending" method="POST" action="{{ route('pending.update', $serviceRequest->id) }}"
        enctype="multipart/form-data">
        @csrf
        @method('PUT')

        {{-- BLOQUE 1: Datos del cliente --}}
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

                <div class="form-group">
                    <label class="form-group__label">Dirección</label>
                    <input type="text" class="form-group__input" value="{{ $userService->address ?? 'N/A' }}" disabled>
                </div>

                <div class="form-group">
                    <label class="form-group__label">Barrio</label>
                    <input type="text" class="form-group__input" value="{{ $userService->neighborhood ?? 'N/A' }}" disabled>
                </div>

                <div class="form-group">
                    <label class="form-group__label">Estrato</label>
                    <input type="text" class="form-group__input" value="{{ $userService->stratum ?? 'N/A' }}" disabled>
                </div>

                <div class="form-group">
                    <label class="form-group__label">Servicio</label>
                    <input type="text" class="form-group__input" value="{{ $userService->service->name ?? 'N/A' }}" disabled>
                </div>

            </div>
        </div>

        {{-- BLOQUE 2: Datos de la solicitud --}}
        <div class="form-section">
            <h3 class="form-section__title">Datos de la solicitud</h3>
            <div class="form-grid">

                <div class="form-group">
                    <label class="form-group__label">Tipo de solicitud</label>
                    <input type="text" class="form-group__input" value="{{ ucfirst($serviceRequest->type) }}" disabled>
                    <input type="hidden" name="type" value="{{ $serviceRequest->type }}">
                </div>

                <div class="form-group">
                    <label for="request_status" class="form-group__label">Estado de la solicitud</label>
                    <select id="request_status" name="request_status" class="form-group__input" required>
                        <option value="" disabled selected>Seleccione una opción</option>
                        @foreach (['pendiente', 'en_proceso', 'completado', 'cancelado'] as $estado)
                            <option value="{{ $estado }}"
                                {{ old('request_status', $serviceRequest->request_status) == $estado ? 'selected' : '' }}>
                                {{ ucfirst(str_replace('_', ' ', $estado)) }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="form-group">
                    <label for="visit_date" class="form-group__label">Fecha de visita</label>
                    <input type="date" id="visit_date" name="visit_date" class="form-group__input"
                        value="{{ old('visit_date', $userService->installation_date ? \Carbon\Carbon::parse($userService->installation_date)->format('Y-m-d') : '') }}">
                </div>

                <div class="form-group">
                    <label for="visit_time_start" class="form-group__label">Hora de la visita</label>
                    <input type="time" id="visit_time_start" name="visit_time_start" class="form-group__input"
                        value="{{ old('visit_time_start', $serviceRequest->visit_time_start ? \Carbon\Carbon::parse($serviceRequest->visit_time_start)->format('H:i') : '') }}">
                </div>

                <div class="form-group">
                    <label for="contract_number" class="form-group__label">Número de contrato</label>
                    <input type="text" id="contract_number" name="contract_number" class="form-group__input"
                        value="{{ old('contract_number', $userService->contract->contract_number ?? '') }}"
                        placeholder="Ej: CNT-2024-001">
                </div>
              

                <div class="form-group">
                    <label for="technicians" class="form-group__label">Técnicos asignados</label>
                    <select id="technicians" name="technicians[]" class="form-group__input" multiple>
                        @foreach ($technicians as $technician)
                            <option value="{{ $technician->id }}"
                                {{ $serviceRequest->technicians->contains($technician->id) ? 'selected' : '' }}>
                                {{ $technician->name }}
                            </option>
                        @endforeach
                    </select>
                    <small>Mantén Ctrl (Windows) o Cmd (Mac) para seleccionar varios</small>
                </div>

                <div class="form-group">
                    <label for="note" class="form-group__label">Nota</label>
                    <textarea id="note" name="note" class="form-group__input" rows="3">{{ old('note', $serviceRequest->note) }}</textarea>
                </div>

            </div>
        </div>

        {{-- BLOQUE 3: Equipos --}}
        <div class="form-section">
            <h3 class="form-section__title">Equipos asignados</h3>
            <div class="form-grid">

                <div class="form-group">
                    <label for="equipment_type" class="form-group__label">Tipo de equipo</label>
                    <select id="equipment_type" name="equipment_type" class="form-group__input">
                        <option value="" disabled {{ !$equipment ? 'selected' : '' }}>Seleccione una opción</option>
                        <option value="router" {{ old('equipment_type', $equipment->type ?? '') == 'router' ? 'selected' : '' }}>Router</option>
                        <option value="onu"    {{ old('equipment_type', $equipment->type ?? '') == 'onu'    ? 'selected' : '' }}>ONU</option>
                        <option value="otro"   {{ old('equipment_type', $equipment->type ?? '') == 'otro'   ? 'selected' : '' }}>Otro</option>
                    </select>
                </div>

                <div class="form-group">
                    <label for="equipment_serial" class="form-group__label">Serial</label>
                    <input type="text" id="equipment_serial" name="equipment_serial" class="form-group__input"
                        value="{{ old('equipment_serial', $equipment->serial ?? '') }}"
                        placeholder="Ej: RTR-2024-001">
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
                            <th>Nota</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($historial as $visita)
                            <tr>
                                <td>{{ $visita->visit_date ? \Carbon\Carbon::parse($visita->visit_date)->format('d/m/Y') : 'Sin fecha' }}</td>
                                <td>{{ $visita->visit_time_start ?? 'Sin hora' }}</td>
                                <td>{{ ucfirst($visita->type) }}</td>
                                <td>{{ ucfirst(str_replace('_', ' ', $visita->request_status)) }}</td>
                                <td>{{ $visita->note ?? 'Sin nota' }}</td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="text-center">Sin historial de visitas.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        <div class="form-actions">
            <button type="button" class="btn-action btn-action--delete"
                onclick="document.getElementById('input-reprogramar').value='1'; this.form.submit();">
                Reprogramar
            </button>
            <input type="hidden" id="input-reprogramar" name="reprogramar" value="">
            <button type="submit" class="btn-action btn-action--edit">Guardar</button>
        </div>

    </form>

    {{-- ACCIONES FUERA DEL FORM PRINCIPAL --}}
    <div class="form-actions" style="margin-top: 0.5rem; gap: 0.5rem;">

        {{-- Limpiar firma --}}
        @if($userService->contract && $userService->contract->signed_at)
            <form method="POST" action="{{ route('pending.clear_signature', $serviceRequest->id) }}">
                @csrf
                <button type="submit" class="btn-action btn-action--delete">
                    <i data-lucide="x"></i> Limpiar firma
                </button>
            </form>
        @endif

        {{-- Permitir firmar --}}
        @if(!$userService->portal_enabled)
            <form method="POST" action="{{ route('pending.enable_portal', $serviceRequest->id) }}">
                @csrf
                <button type="submit" class="btn-action btn-action--edit">
                    <i data-lucide="unlock"></i> Permitir firmar
                </button>
            </form>
        @endif

    </div>

</x-app-layout>