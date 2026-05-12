<x-app-layout>
    <x-slot name="header">
        Pendientes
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

    <div class="page-body">
        <div class="table-container">
            <table class="data-table">
                <thead>
                    <tr>
                        <th>Nombre</th>
                        <th>Documento</th>
                        <th>Dirección</th>
                        <th>Celular</th>
                        <th>Estado del servicio</th>
                        <th>Tipo de solicitud</th>
                        <th>Estado solicitud</th>
                        <th>Fecha instalación</th>
                        <th>Hora visita</th>
                        <th>Acciones</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($requests as $serviceRequest)
                        @php
                            $userService = $serviceRequest->userService;
                            $user        = $userService->user;
                        @endphp
                        <tr>
                            <td>{{ $user->name }}</td>
                            <td>{{ $user->document_number }}</td>
                            <td>{{ $userService->address ?? 'N/A' }}</td>
                            <td>{{ $user->mobile }}</td>
                            <td>{{ ucfirst($userService->service_status) }}</td>
                            <td>{{ ucfirst($serviceRequest->type) }}</td>
                            <td>{{ ucfirst(str_replace('_', ' ', $serviceRequest->request_status)) }}</td>
                            <td>
                                {{ $userService->installation_date
                                    ? \Carbon\Carbon::parse($userService->installation_date)->format('d/m/Y')
                                    : '—' }}
                            </td>
                            <td>
                                {{ $serviceRequest->visit_time_start
                                    ? \Carbon\Carbon::parse($serviceRequest->visit_time_start)->format('h:i a')
                                    : '—' }}
                            </td>
                            <td>
                                <div class="data-table__cell--actions">

                                    {{-- Editar --}}
                                    @can('editar_pendiente')
                                        <a href="{{ route('pending.edit', $serviceRequest->id) }}"
                                            class="btn-action btn-action--edit">
                                            <i data-lucide="pencil"></i>
                                        </a>
                                    @endcan

                                    {{-- Revisar --}}
                                    @can('revisar_pendiente')
                                        @if ($userService->portal_enabled && $userService->contract && $userService->contract->signed_at)
                                            <a href="{{ route('pending.review', $serviceRequest->id) }}"
                                                class="btn-action btn-action--view">
                                                <i data-lucide="clipboard-check"></i>
                                            </a>
                                        @endif
                                    @endcan

                                    {{-- Eliminar --}}
                                    @can('eliminar_pendiente')
                                        <form id="form-delete-{{ $serviceRequest->id }}"
                                            action="{{ route('pending.destroy', $serviceRequest->id) }}"
                                            method="POST">
                                            @csrf
                                            @method('DELETE')
                                            <button type="button" class="btn-action btn-action--delete"
                                            onclick="confirmarEliminarPending({{ $serviceRequest->id }}, '{{ addslashes($user->name) }}', '{{ ucfirst($serviceRequest->type) }}')"
                                                >
                                                <i data-lucide="trash-2"></i>
                                            </button>
                                        </form>
                                    @endcan

                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="10" class="text-center">No hay solicitudes pendientes.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="pagination-wrapper">
            {{ $requests->links() }}
        </div>
    </div>
</x-app-layout>