<x-app-layout>
    @if (session('success'))
        <script>
            document.addEventListener('DOMContentLoaded', () => {
                Swal.fire({
                    icon: 'success',
                    title: '¡Actualizado!',
                    text: '{{ session('success') }}',
                    confirmButtonColor: '#0064B2',
                });
            });
        </script>
    @endif
    <x-slot name="header">
        Preinscritos
    </x-slot>

    <div class="page-body">

        {{-- CREAR NUEVO PREINSCRITO --}}
        @can('crear_preinscrito')
            <div class="table-toolbar">
                <a href="{{ route('pre_registration.create') }}" class="btn-action btn-action--edit">
                    <i data-lucide="user-plus"></i>
                    Nuevo preinscrito
                </a>
            </div>
        @endcan

        <div class="table-container">
            <table class="data-table">
                <thead>
                    <tr>
                        <th>Nombre</th>
                        <th>Tipo de documento</th>
                        <th>Documento</th>
                        <th>Celular</th>
                        <th>Teléfono</th>
                        <th>Correo</th>
                        <th>Acciones</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($users as $user)
                        <tr>
                            <td>{{ $user->name }}</td>
                            <td>{{ $user->document_type }}</td>
                            <td>{{ $user->document_number }}</td>
                            <td>{{ $user->mobile }}</td>
                            <td>{{ $user->phone ?? 'N/A' }}</td>
                            <td>{{ $user->email }}</td>
                            <td>
                                <div class="data-table__cell--actions">

                                    {{-- Editar --}}
                                    @can('editar_preinscrito')
                                        <a href="{{ route('pre_registration.edit', $user->id) }}"
                                            class="btn-action btn-action--edit">
                                            <i data-lucide="pencil"></i>
                                        </a>
                                    @endcan

                                    {{-- Subir documentos (cajera) --}}
                                    @cannot('editar_preinscrito')
                                        @can('subir_documentos')
                                            <a href="{{ route('pre_registration.upload', $user->id) }}"
                                                class="btn-action btn-action--view">
                                                <i data-lucide="upload"></i>
                                            </a>
                                        @endcan
                                    @endcannot

                                    {{-- Eliminar --}}
                                    @can('eliminar_preinscrito')
                                        <form id="form-delete-{{ $user->id }}"
                                            action="{{ route('pre_registration.destroy', $user->id) }}"
                                            method="POST">
                                            @csrf
                                            @method('DELETE')
                                            <button type="button" class="btn-action btn-action--delete"
                                                onclick="confirmarEliminar({{ $user->id }}, '{{ addslashes($user->name) }}')">
                                                <i data-lucide="trash-2"></i>
                                            </button>
                                        </form>
                                    @endcan

                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="text-center">No hay registros.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="pagination-wrapper">
            {{ $users->links() }}
        </div>

    </div>
</x-app-layout>