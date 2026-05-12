<x-app-layout>
    <x-slot name="header">
        Clientes
    </x-slot>

    @if(session('success'))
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

        {{-- Buscador --}}
        <form method="GET" action="{{ route('clients.index') }}" class="table-toolbar">
            <input type="text" name="search" value="{{ request('search') }}"
                placeholder="Buscar por nombre o cédula..." class="form-group__input">
            <button type="submit" class="btn-action btn-action--edit">Buscar</button>
            <a href="{{ route('clients.index') }}" class="btn-action btn-action--delete">Limpiar</a>
        </form>

        {{-- Tabla --}}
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
                    @forelse($users as $user)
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
                                    @can('editar_cliente')
                                        <a href="{{ route('clients.edit', $user->id) }}"
                                            class="btn-action btn-action--edit">
                                            <i data-lucide="pencil"></i>
                                        </a>
                                    @endcan

                                    {{-- Revisar --}}
                                    @can('ver_cliente')
                                        <a href="{{ route('clients.review', $user->id) }}"
                                            class="btn-action btn-action--view">
                                            <i data-lucide="clipboard-check"></i>
                                        </a>
                                    @endcan

                                    {{-- Eliminar --}}
                                    @can('eliminar_cliente')
                                        <form id="form-delete-{{ $user->id }}"
                                            action="{{ route('clients.destroy', $user->id) }}"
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
                            <td colspan="7" class="text-center">No se encontraron clientes.</td>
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