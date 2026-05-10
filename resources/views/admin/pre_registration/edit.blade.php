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

    @if ($errors->any())
        <div class="alert alert--error">
            <ul class="alert__list">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form id="form-preinscrito" method="POST" action="{{ route('pre_registration.update', $user->id) }}"
        enctype="multipart/form-data">
        @csrf
        @method('PUT')

        {{-- BLOQUE 1: Datos personales --}}
        <div class="form-section">
            <h3 class="form-section__title">Datos personales</h3>
            <div class="form-grid">

                <div class="form-group">
                    <label class="form-group__label">Fecha de preinscripción</label>
                    <input type="text" class="form-group__input"
                        value="{{ $userService->created_at->format('d/m/Y h:i a') }}" disabled>
                </div>

                <div class="form-group">
                    <label for="name" class="form-group__label">Nombre completo</label>
                    <input type="text" id="name" name="name" class="form-group__input" required
                        value="{{ old('name', $user->name) }}">
                </div>

                <div class="form-group">
                    <label for="document_type" class="form-group__label">Tipo de documento</label>
                    <select id="document_type" name="document_type" class="form-group__input" required>
                        <option value="" disabled selected>Seleccione una opción</option>
                        @foreach (['Cédula', 'Pasaporte', 'Cédula de extranjería', 'PPT'] as $tipo)
                            <option value="{{ $tipo }}"
                                {{ old('document_type', $user->document_type) == $tipo ? 'selected' : '' }}>
                                {{ $tipo }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="form-group">
                    <label for="document_number" class="form-group__label">Número de documento</label>
                    <input type="text" id="document_number" name="document_number" class="form-group__input" required
                        value="{{ $errors->has('document_number') ? $user->document_number : old('document_number', $user->document_number) }}">
                </div>

                <div class="form-group">
                    <label for="mobile" class="form-group__label">Celular</label>
                    <input type="tel" id="mobile" name="mobile" class="form-group__input" required
                        value="{{ old('mobile', $user->mobile) }}">
                </div>

                <div class="form-group">
                    <label for="phone" class="form-group__label">Teléfono</label>
                    <input type="tel" id="phone" name="phone" class="form-group__input"
                        value="{{ old('phone', $user->phone) }}">
                </div>

                <div class="form-group">
                    <label for="email" class="form-group__label">Correo electrónico</label>
                    <input type="email" id="email" name="email" class="form-group__input" required
                        value="{{ old('email', $user->email) }}">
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
                        value="{{ old('address', $userService->address ?? '') }}">
                </div>

                <div class="form-group">
                    <label for="neighborhood" class="form-group__label">Barrio</label>
                    <input type="text" id="neighborhood" name="neighborhood" class="form-group__input"
                        value="{{ old('neighborhood', $userService->neighborhood ?? '') }}">
                </div>

                <div class="form-group">
                    <label for="stratum" class="form-group__label">Estrato</label>
                    <select id="stratum" name="stratum" class="form-group__input">
                        <option value="" disabled selected>Seleccione una opción</option>
                        <option value="1-3"
                            {{ old('stratum', $userService->stratum ?? '') == '1-3' ? 'selected' : '' }}>Estrato 1, 2 o
                            3</option>
                        <option value="4-6"
                            {{ old('stratum', $userService->stratum ?? '') == '4-6' ? 'selected' : '' }}>Estrato 4, 5 o
                            6</option>
                    </select>
                </div>

                <div class="form-group">
                    <label for="service_id" class="form-group__label">Servicio</label>
                    <select id="service_id" name="service_id" class="form-group__input" required>
                        <option value="" disabled selected>Seleccione una opción</option>
                        @foreach ($services as $service)
                            <option value="{{ $service->id }}"
                                {{ old('service_id', $userService->service_id ?? '') == $service->id ? 'selected' : '' }}>
                                {{ ucfirst($service->name) }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="form-group">
                    <label for="price" class="form-group__label">Precio</label>
                    <select id="price" name="price" class="form-group__input" required>
                        <option value="" disabled selected>Seleccione una opción</option>
                        @foreach ($prices as $price)
                            <option value="{{ $price->id }}"
                                {{ old('price', $userService->service_price_id ?? '') == $price->id ? 'selected' : '' }}>
                                {{ $price->price == 0 ? 'Cortesía (sin costo)' : number_format($price->price, 0, ',', '.') }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="form-group">
                    <label for="service_status" class="form-group__label">Estado del servicio</label>
                    <select id="service_status" name="service_status" class="form-group__input" required>
                        <option value="" disabled selected>Seleccione una opción</option>
                        @foreach (['preinscrito', 'pendiente'] as $estado)
                            <option value="{{ $estado }}"
                                {{ old('service_status', $userService->service_status ?? '') == $estado ? 'selected' : '' }}>
                                {{ ucfirst($estado) }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="form-group">
                    <label for="visit_schedule" class="form-group__label">Horario de visita</label>
                    <select id="visit_schedule" name="visit_schedule" class="form-group__input">
                        <option value="" disabled selected>Seleccione una opción</option>
                        <option value="am"
                            {{ old('visit_schedule', $userService->visit_schedule ?? '') == 'am' ? 'selected' : '' }}>7
                            am a 12 pm</option>
                        <option value="pm"
                            {{ old('visit_schedule', $userService->visit_schedule ?? '') == 'pm' ? 'selected' : '' }}>
                            12 pm a 4 pm</option>
                    </select>
                </div>

                <div class="form-group">
                    <label for="installation_date" class="form-group__label">Fecha de instalación</label>
                    <input type="date" id="installation_date" name="installation_date" class="form-group__input"
                        value="{{ old('installation_date', $userService->installation_date ? \Carbon\Carbon::parse($userService->installation_date)->format('Y-m-d') : '') }}">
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
                        value="{{ old('ref_nombre', $reference->name ?? '') }}">
                </div>

                <div class="form-group">
                    <label for="ref_telefono" class="form-group__label">Teléfono de referencia</label>
                    <input type="tel" id="ref_telefono" name="ref_telefono" class="form-group__input"
                        value="{{ old('ref_telefono', $reference->phone ?? '') }}">
                </div>

            </div>
        </div>

        {{-- BLOQUE 4: Documentos --}}
        <div class="form-section">
            <h3 class="form-section__title">Documentos</h3>
            <div class="form-grid">

                {{-- Cédula --}}
                <div class="form-group">
                    <label for="document_file" class="form-group__label">Cédula, Pasaporte, Cédula de extranjería o
                        PPT</label>

                    @if ($user->document_file && Storage::disk('local')->exists($user->document_file))
                        @php
                            $mimeType = Storage::disk('local')->mimeType($user->document_file);
                            $base64 = base64_encode(Storage::disk('local')->get($user->document_file));
                        @endphp
                        <div class="doc-preview">
                            @if (Str::startsWith($mimeType, 'image/'))
                                <img src="data:{{ $mimeType }};base64,{{ $base64 }}"
                                    class="doc-preview__thumb">
                            @elseif($mimeType === 'application/pdf')
                                <iframe src="data:{{ $mimeType }};base64,{{ $base64 }}"
                                    class="doc-preview__iframe"></iframe>
                            @endif
                            <a href="{{ URL::temporarySignedRoute('clients.document.view', now()->addSeconds(30), $user->id) }}"
                                target="_blank" class="btn-action btn-action--edit">
                                Ver documento
                            </a>
                        </div>
                    @endif

                    <input type="file" id="document_file" name="document_file" class="form-group__input"
                        accept="application/pdf,image/*">
                </div>

                {{-- Cuenta de servicios --}}
                <div class="form-group">
                    <label for="service_file" class="form-group__label">Cuenta de servicios</label>

                    @if ($userService && $userService->service_file && Storage::disk('local')->exists($userService->service_file))
                        @php
                            $mimeType2 = Storage::disk('local')->mimeType($userService->service_file);
                            $base642 = base64_encode(Storage::disk('local')->get($userService->service_file));
                        @endphp
                        <div class="doc-preview">
                            @if (Str::startsWith($mimeType2, 'image/'))
                                <img src="data:{{ $mimeType2 }};base64,{{ $base642 }}"
                                    class="doc-preview__thumb">
                            @elseif($mimeType2 === 'application/pdf')
                                <iframe src="data:{{ $mimeType2 }};base64,{{ $base642 }}"
                                    class="doc-preview__iframe"></iframe>
                            @endif
                            <div class="doc-preview__actions">
                                <a href="{{ URL::temporarySignedRoute('clients.service_file.view', now()->addSeconds(30), $userService->id) }}"
                                    target="_blank" class="btn-action btn-action--edit">
                                    Ver documento
                                </a>
                            </div>
                        </div>
                    @endif

                    <input type="file" id="service_file" name="service_file" class="form-group__input"
                        accept="application/pdf,image/*">
                </div>

            </div>
        </div>

        <div class="form-actions">
            <button type="button" id="btn-guardar" class="btn-action btn-action--edit"
                data-doc-file="{{ $user->document_file ? 'si' : '' }}"
                data-service-file="{{ $userService && $userService->service_file ? 'si' : '' }}">
                Guardar
            </button>
        </div>

    </form>

</x-app-layout>
