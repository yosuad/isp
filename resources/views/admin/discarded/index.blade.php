<x-app-layout>
    <x-slot name="header">
        Descartados
    </x-slot>

    <div class="page-body">

        {{-- Buscador --}}
        <form method="GET" action="{{ route('discarded.index') }}" class="table-toolbar">
            <input type="text" name="search" value="{{ request('search') }}"
                placeholder="Buscar por nombre o cédula..." class="form-group__input">
            <button type="submit" class="btn-action btn-action--edit">Buscar</button>
            <a href="{{ route('discarded.index') }}" class="btn-action btn-action--delete">Limpiar</a>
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
                        <th>Servicio</th>
                        <th>Fecha de preinscripción</th>
                        <th>Acciones</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($users as $item)
                        <tr>
                            <td>{{ $item->user->name ?? 'N/A' }}</td>
                            <td>{{ $item->user->document_type ?? 'N/A' }}</td>
                            <td>{{ $item->user->document_number ?? 'N/A' }}</td>
                            <td>{{ $item->user->mobile ?? 'N/A' }}</td>
                            <td>{{ $item->service->name ?? 'N/A' }}</td>
                            <td>{{ $item->pre_registered_at ? \Carbon\Carbon::parse($item->pre_registered_at)->format('d/m/Y') : 'N/A' }}</td>
                            <td>
                                <div class="data-table__cell--actions">
                                    <a href="{{ route('pre_registration.edit', $item->user->id) }}"
                                        class="btn-action btn-action--edit">
                                        <i data-lucide="pencil"></i>
                                    </a>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="text-center">No hay registros descartados.</td>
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