<x-app-layout>
    <x-slot name="header">
        Revisión de solicitud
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
        $user = $userService->user;
    @endphp

    <form id="form-pending" method="POST" action="{{ route('pending.update_review', $serviceRequest->id) }}"
        enctype="multipart/form-data">
        @csrf
        @method('PUT')

        {{-- BLOQUE 1: Datos del cliente --}}
        <div class="form-section">
            <h3 class="form-section__title">Datos del cliente</h3>
            <div class="form-grid">

                <div class="form-group">
                    <label class="form-group__label">Fecha de preinscripción</label>
                    <input type="text" class="form-group__input"
                        value="{{ $userService->created_at->format('d/m/Y h:i a') }}" disabled>
                </div>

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

                <div class="form-group">
                    <label class="form-group__label">Precio</label>
                    <input type="text" class="form-group__input"
                        value="{{ $userService->servicePrice ? ($userService->servicePrice->price == 0 ? 'Cortesía (sin costo)' : '$' . number_format($userService->servicePrice->price, 0, ',', '.')) : 'N/A' }}"
                        disabled>
                </div>

                <div class="form-group">
                    <label class="form-group__label">Estado del servicio</label>
                    <input type="text" class="form-group__input" value="{{ ucfirst($userService->service_status) }}" disabled>
                </div>

                <div class="form-group">
                    <label class="form-group__label">Horario preferido</label>
                    <input type="text" class="form-group__input"
                        value="{{ $userService->visit_schedule == 'am' ? '7 am a 12 pm' : ($userService->visit_schedule == 'pm' ? '12 pm a 4 pm' : 'No especificado') }}"
                        disabled>
                </div>

            </div>
        </div>

        {{-- BLOQUE 3: Datos de la solicitud --}}
        <div class="form-section">
            <h3 class="form-section__title">Datos de la solicitud</h3>
            <div class="form-grid">

                <div class="form-group">
                    <label class="form-group__label">Tipo de solicitud</label>
                    <input type="text" class="form-group__input" value="{{ ucfirst($serviceRequest->type) }}" disabled>
                    <input type="hidden" name="type" value="{{ $serviceRequest->type }}">
                </div>

                <div class="form-group">
                    <label class="form-group__label">Número de contrato</label>
                    <input type="text" class="form-group__input"
                        value="{{ $userService->contract->contract_number ?? 'Sin contrato' }}" disabled>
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
                    <textarea id="note" name="note" class="form-group__input"
                        rows="3">{{ old('note', $serviceRequest->note) }}</textarea>
                </div>

            </div>
        </div>

        {{-- BLOQUE 4: Equipos con múltiples filas --}}
        <div class="form-section"
            x-data="{
                equipos: {{ json_encode(
                    $equipos->count() > 0
                        ? $equipos->map(fn($e) => ['type' => $e->type, 'serial' => $e->serial])->values()
                        : [['type' => '', 'serial' => '']]
                ) }}
            }">

            <div class="form-section__header">
                <h3 class="form-section__title">Equipos asignados</h3>
                <button type="button" class="btn-action btn-action--edit"
                    @click="equipos.push({ type: '', serial: '' })">
                    <i data-lucide="plus"></i> Agregar equipo
                </button>
            </div>

            <template x-for="(equipo, index) in equipos" :key="index">
                <div class="form-grid" style="margin-top: 0.75rem; align-items: end;">

                    <div class="form-group">
                        <label class="form-group__label">Tipo de equipo</label>
                        <select :name="'equipos[' + index + '][type]'" class="form-group__input" x-model="equipo.type">
                            <option value="" disabled>Seleccione una opción</option>
                            <option value="router">Router</option>
                            <option value="onu">ONU</option>
                            <option value="deco">Deco</option>
                            <option value="otro">Otro</option>
                        </select>
                    </div>

                    <div class="form-group">
                        <label class="form-group__label">Serial</label>
                        <input type="text" :name="'equipos[' + index + '][serial]'"
                            class="form-group__input"
                            x-model="equipo.serial"
                            placeholder="Ej: RTR-2024-001">
                    </div>

                    <div class="form-group" style="flex: 0;">
                        <button type="button" class="btn-action btn-action--delete"
                            x-show="equipos.length > 1"
                            @click="equipos.splice(index, 1)">
                            <i data-lucide="trash-2"></i>
                        </button>
                    </div>

                </div>
            </template>

        </div>

        {{-- BLOQUE 5: Historial de visitas --}}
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
                                <td>{{ $visita->visit_date ? \Carbon\Carbon::parse($visita->visit_date)->format('d/m/Y') : 'Sin fecha' }}</td>
                                <td>{{ $visita->visit_time_start ? \Carbon\Carbon::parse($visita->visit_time_start)->format('h:i a') : 'Sin hora' }}</td>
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

        {{-- ACCIONES --}}
        <div class="form-actions" x-data="{ modalReprogramar: false }">

            <button type="button" class="btn-action btn-action--delete"
                @click="
                    document.getElementById('repro_nota').value = document.getElementById('note').value;
                    modalReprogramar = true;
                ">
                Reprogramar
            </button>
            <input type="hidden" id="input-reprogramar" name="reprogramar" value="">
            <input type="hidden" id="input-nota-cancelada" name="nota_cancelada" value="">
            <button type="submit" class="btn-action btn-action--edit">Guardar</button>

            {{-- Modal reprogramar --}}
            <div class="modal" x-show="modalReprogramar" x-cloak>
                <div class="modal__backdrop" @click="modalReprogramar = false"></div>
                <div class="modal__box">
                    <h3 class="modal__title">Reprogramar visita</h3>

                    <div class="form-grid">
                        <div class="form-group">
                            <label for="repro_fecha" class="form-group__label">Nueva fecha</label>
                            <input type="date" id="repro_fecha" class="form-group__input">
                        </div>
                        <div class="form-group">
                            <label for="repro_hora" class="form-group__label">Nueva hora</label>
                            <input type="time" id="repro_hora" class="form-group__input">
                        </div>
                        <div class="form-group" style="grid-column: 1 / -1;">
                            <label for="repro_nota" class="form-group__label">Motivo de reprogramación</label>
                            <textarea id="repro_nota" class="form-group__input" rows="3"
                                placeholder="Explique el motivo..."></textarea>
                        </div>
                    </div>

                    <div class="modal__actions">
                        <button type="button" class="btn-action btn-action--delete"
                            @click="modalReprogramar = false">
                            Cancelar
                        </button>
                        <button type="button" class="btn-action btn-action--edit"
                            @click="
                                if (!document.getElementById('repro_nota').value.trim()) {
                                    Swal.fire({ icon: 'warning', title: 'Campo requerido', text: 'Debe ingresar el motivo de reprogramación.', confirmButtonColor: '#0064B2' });
                                    return;
                                }
                                if (!document.getElementById('repro_fecha').value) {
                                    Swal.fire({ icon: 'warning', title: 'Campo requerido', text: 'Debe ingresar la nueva fecha.', confirmButtonColor: '#0064B2' });
                                    return;
                                }
                                if (!document.getElementById('repro_hora').value) {
                                    Swal.fire({ icon: 'warning', title: 'Campo requerido', text: 'Debe ingresar la nueva hora.', confirmButtonColor: '#0064B2' });
                                    return;
                                }
                                document.getElementById('input-reprogramar').value = '1';
                                document.getElementById('input-nota-cancelada').value = document.getElementById('repro_nota').value;
                                document.getElementById('visit_date').value = document.getElementById('repro_fecha').value;
                                document.getElementById('visit_time_start').value = document.getElementById('repro_hora').value;
                                document.getElementById('note').value = '';
                                modalReprogramar = false;
                                document.getElementById('form-pending').submit();
                            ">
                            Confirmar reprogramación
                        </button>
                    </div>
                </div>
            </div>

        </div>

    </form>

</x-app-layout>