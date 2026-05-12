<x-app-layout>
    <x-slot name="header">
        Registrar preinscrito
    </x-slot>

    @if (session('success'))
        <script>
            document.addEventListener('DOMContentLoaded', () => {
                Swal.fire({
                    icon: 'success',
                    title: '¡Guardado!',
                    text: '{{ session('success') }}',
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
                    html: '{!! implode('<br>', $errors->all()) !!}',
                    confirmButtonColor: '#0064B2',
                });
            });
        </script>
    @endif

    <form id="form-create" method="POST" action="{{ route('pre_registration.store') }}" enctype="multipart/form-data">
        @csrf

        {{-- BLOQUE 1: Datos personales --}}
        <div class="form-section">
            <h3 class="form-section__title">Datos personales</h3>
            <div class="form-grid">

                <div class="form-group">
                    <label for="name" class="form-group__label">Nombre completo</label>
                    <input type="text" id="name" name="name" class="form-group__input" required
                        value="{{ old('name') }}">
                </div>

                <div class="form-group">
                    <label for="document_type" class="form-group__label">Tipo de documento</label>
                    <select id="document_type" name="document_type" class="form-group__input" required>
                        <option value="" disabled selected>Seleccione una opción</option>
                        @foreach (['Cédula', 'Pasaporte', 'Cédula de extranjería', 'PPT'] as $tipo)
                            <option value="{{ $tipo }}" {{ old('document_type') == $tipo ? 'selected' : '' }}>
                                {{ $tipo }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="form-group">
                    <label for="document_number" class="form-group__label">Número de documento</label>
                    <input type="text" id="document_number" name="document_number" class="form-group__input" required
                        value="{{ old('document_number') }}">
                </div>

                <div class="form-group">
                    <label for="mobile" class="form-group__label">Celular</label>
                    <input type="tel" id="mobile" name="mobile" class="form-group__input" required
                        value="{{ old('mobile') }}">
                </div>

                <div class="form-group">
                    <label for="phone" class="form-group__label">Teléfono</label>
                    <input type="tel" id="phone" name="phone" class="form-group__input"
                        value="{{ old('phone') }}">
                </div>

                <div class="form-group">
                    <label for="email" class="form-group__label">Correo electrónico</label>
                    <input type="email" id="email" name="email" class="form-group__input" required
                        value="{{ old('email') }}">
                </div>

            </div>
        </div>

        {{-- BLOQUE 2: Datos de instalación --}}
        <div class="form-section">
            <h3 class="form-section__title">Datos de instalación</h3>
            <div class="form-grid">

                <div class="form-group">
                    <label for="address" class="form-group__label">Dirección</label>
                    <input type="text" id="address" name="address" class="form-group__input" required
                        value="{{ old('address') }}">
                </div>

                <div class="form-group">
                    <label for="neighborhood" class="form-group__label">Barrio</label>
                    <input type="text" id="neighborhood" name="neighborhood" class="form-group__input"
                        value="{{ old('neighborhood') }}">
                </div>

                <div class="form-group">
                    <label for="stratum" class="form-group__label">Estrato</label>
                    <select id="stratum" name="stratum" class="form-group__input">
                        <option value="" disabled selected>Seleccione una opción</option>
                        <option value="1-3" {{ old('stratum') == '1-3' ? 'selected' : '' }}>Estrato 1, 2 o 3
                        </option>
                        <option value="4-6" {{ old('stratum') == '4-6' ? 'selected' : '' }}>Estrato 4, 5 o 6
                        </option>
                    </select>
                </div>

                <div class="form-group">
                    <label for="service_id" class="form-group__label">Servicio</label>
                    <select id="service_id" name="service_id" class="form-group__input" required>
                        <option value="" disabled selected>Seleccione una opción</option>
                        @foreach ($services as $service)
                            <option value="{{ $service->id }}"
                                {{ old('service_id') == $service->id ? 'selected' : '' }}>
                                {{ ucfirst($service->name) }}
                                @if ($service->prices->isNotEmpty())
                                    — ${{ number_format($service->prices->first()->price, 0, ',', '.') }}
                                @endif
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="form-group">
                    <label for="visit_schedule" class="form-group__label">Horario de visita</label>
                    <select id="visit_schedule" name="visit_schedule" class="form-group__input">
                        <option value="" disabled selected>Seleccione una opción</option>
                        <option value="am" {{ old('visit_schedule') == 'am' ? 'selected' : '' }}>7 am a 12 pm
                        </option>
                        <option value="pm" {{ old('visit_schedule') == 'pm' ? 'selected' : '' }}>12 pm a 4 pm
                        </option>
                    </select>
                </div>

            </div>
        </div>

        {{-- BLOQUE 3: Referencia --}}
        <div class="form-section">
            <h3 class="form-section__title">Referencia personal</h3>
            <div class="form-grid">

                <div class="form-group">
                    <label for="ref_nombre" class="form-group__label">Nombre de referencia</label>
                    <input type="text" id="ref_nombre" name="ref_nombre" class="form-group__input"
                        value="{{ old('ref_nombre') }}">
                </div>

                <div class="form-group">
                    <label for="ref_telefono" class="form-group__label">Teléfono de referencia</label>
                    <input type="tel" id="ref_telefono" name="ref_telefono" class="form-group__input"
                        value="{{ old('ref_telefono') }}">
                </div>

            </div>
        </div>

        <div class="form-actions">
            <button type="submit" class="btn-action btn-action--edit">Guardar</button>
        </div>

    </form>
    @push('scripts')
        @vite('resources/js/forms/validate-form.js')
    @endpush

</x-app-layout>
