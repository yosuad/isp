<x-app-layout>
    <x-slot name="header">
        Reportes
    </x-slot>

    <div class="page-body">

        {{-- FILTROS --}}
        <form method="GET" action="{{ route('reports.index') }}" class="form-section">
            <div class="form-grid">

                <div class="form-group">
                    <label for="tipo" class="form-group__label">Tipo</label>
                    <select id="tipo" name="tipo" class="form-group__input">
                        <option value="preinscrito" {{ $tipo == 'preinscrito' ? 'selected' : '' }}>Preinscritos</option>
                        <option value="activo"      {{ $tipo == 'activo'      ? 'selected' : '' }}>Instalados</option>
                        <option value="suspendido"  {{ $tipo == 'suspendido'  ? 'selected' : '' }}>Suspendidos</option>
                        <option value="retirado"    {{ $tipo == 'retirado'    ? 'selected' : '' }}>Retirados</option>
                    </select>
                </div>

                <div class="form-group">
                    <label for="desde" class="form-group__label">Desde</label>
                    <input type="date" id="desde" name="desde" class="form-group__input"
                        value="{{ $desde }}">
                </div>

                <div class="form-group">
                    <label for="hasta" class="form-group__label">Hasta</label>
                    <input type="date" id="hasta" name="hasta" class="form-group__input"
                        value="{{ $hasta }}">
                </div>

                <div class="form-group" style="justify-content: flex-end; align-self: flex-end;">
                    <button type="submit" class="btn-action btn-action--edit">Buscar</button>
                </div>

            </div>
        </form>

        {{-- TOTAL --}}
        <div class="report-total">
            <span>Total: <strong>{{ $total }}</strong> registros</span>
        </div>

        {{-- TABLA --}}
        <div class="table-container">
            <table class="data-table">
                <thead>
                    <tr>
                        <th>Nombre</th>
                        <th>Documento</th>
                        <th>Celular</th>
                        <th>Servicio</th>
                        <th>Fecha</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($resultados as $item)
                        <tr>
                            <td>{{ $item->user->name ?? 'N/A' }}</td>
                            <td>{{ $item->user->document_number ?? 'N/A' }}</td>
                            <td>{{ $item->user->mobile ?? 'N/A' }}</td>
                            <td>{{ $item->service->name ?? 'N/A' }}</td>
                            <td>{{ $item->created_at->format('d/m/Y') }}</td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="text-center">No hay registros.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="pagination-wrapper">
            {{ $resultados->links() }}
        </div>

    </div>
</x-app-layout>