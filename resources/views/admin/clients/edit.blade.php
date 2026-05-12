<x-app-layout>
    <x-slot name="header">
        Editar cliente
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

    <form id="form-client" method="POST" action="{{ route('clients.update', $user->id) }}"
        enctype="multipart/form-data">
        @csrf
        @method('PUT')

        {{-- BLOQUE 1: Datos del cliente --}}
        <div class="form-section">
            <h3 class="form-section__title">Datos del cliente</h3>
            <div class="form-grid">

                <div class="form-group">
                    <label class="form-group__label">Fecha de instalación</label>
                    <input type="text" class="form-group__input"
                        value="{{ $userService->activated_at ? \Carbon\Carbon::parse($userService->activated_at)->format('d/m/Y') : 'Sin fecha' }}"
                        disabled>
                </div>

                <div class="form-group">
                    <label for="name" class="form-group__label">Nombre completo</label>
                    <input type="text" id="name" name="name" class="form-group__input"
                        value="{{ old('name', $user->name) }}" required>
                </div>

                <div class="form-group">
                    <label for="document_type" class="form-group__label">Tipo de documento</label>
                    <select id="document_type" name="document_type" class="form-group__input" required>
                        <option value="" disabled>Seleccione una opción</option>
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
                    <input type="text" id="document_number" name="document_number" class="form-group__input"
                        value="{{ old('document_number', $user->document_number) }}" required>
                </div>

                <div class="form-group">
                    <label for="mobile" class="form-group__label">Celular</label>
                    <input type="tel" id="mobile" name="mobile" class="form-group__input"
                        value="{{ old('mobile', $user->mobile) }}" required>
                </div>

                <div class="form-group">
                    <label for="phone" class="form-group__label">Teléfono</label>
                    <input type="tel" id="phone" name="phone" class="form-group__input"
                        value="{{ old('phone', $user->phone) }}">
                </div>

                <div class="form-group">
                    <label for="email" class="form-group__label">Correo electrónico</label>
                    <input type="email" id="email" name="email" class="form-group__input"
                        value="{{ old('email', $user->email) }}" required>
                </div>

            </div>
        </div>

        {{-- BLOQUE 2: Datos del servicio --}}
        <div class="form-section">
            <h3 class="form-section__title">Datos del servicio</h3>
            <div class="form-grid">

                <div class="form-group">
                    <label class="form-group__label">Dirección</label>
                    <input type="text" class="form-group__input"
                        value="{{ $userService->address ?? 'N/A' }}" disabled>
                </div>

                <div class="form-group">
                    <label class="form-group__label">Barrio</label>
                    <input type="text" class="form-group__input"
                        value="{{ $userService->neighborhood ?? 'N/A' }}" disabled>
                </div>

                <div class="form-group">
                    <label class="form-group__label">Estrato</label>
                    <input type="text" class="form-group__input"
                        value="{{ $userService->stratum ?? 'N/A' }}" disabled>
                </div>

                <div class="form-group">
                    <label for="service_id" class="form-group__label">Servicio</label>
                    <select id="service_id" name="service_id" class="form-group__input" required>
                        <option value="" disabled>Seleccione una opción</option>
                        @foreach ($services as $service)
                            <option value="{{ $service->id }}"
                                {{ old('service_id', $userService->service_id) == $service->id ? 'selected' : '' }}>
                                {{ ucfirst($service->name) }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="form-group">
                    <label for="price" class="form-group__label">Precio</label>
                    <select id="price" name="price" class="form-group__input" required>
                        <option value="" disabled>Seleccione una opción</option>
                        @foreach ($prices as $price)
                            <option value="{{ $price->id }}"
                                {{ old('price', $userService->service_price_id) == $price->id ? 'selected' : '' }}>
                                {{ $price->price == 0 ? 'Cortesía (sin costo)' : number_format($price->price, 0, ',', '.') }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="form-group">
                    <label class="form-group__label">Estado del servicio</label>
                    <input type="text" class="form-group__input"
                        value="{{ ucfirst($userService->service_status) }}" disabled>
                </div>

                <div class="form-group">
                    <label for="visit_schedule" class="form-group__label">Horario preferido del cliente</label>
                    <select id="visit_schedule" name="visit_schedule" class="form-group__input">
                        <option value="" disabled>Seleccione una opción</option>
                        <option value="am" {{ old('visit_schedule', $userService->visit_schedule) == 'am' ? 'selected' : '' }}>7 am a 12 pm</option>
                        <option value="pm" {{ old('visit_schedule', $userService->visit_schedule) == 'pm' ? 'selected' : '' }}>12 pm a 4 pm</option>
                    </select>
                </div>

            </div>
        </div>

        {{-- BLOQUE 3: Documentos (solo lectura) --}}
        <div class="form-section">
            <h3 class="form-section__title">Documentos</h3>
            <div class="form-grid">

                <div class="form-group">
                    <label class="form-group__label">Cédula / Pasaporte / Documento</label>
                    @if ($user->document_file && Storage::disk('local')->exists($user->document_file))
                        @php
                            $mimeType = Storage::disk('local')->mimeType($user->document_file);
                            $base64   = base64_encode(Storage::disk('local')->get($user->document_file));
                        @endphp
                        <div class="doc-preview">
                            @if (Str::startsWith($mimeType, 'image/'))
                                <img src="data:{{ $mimeType }};base64,{{ $base64 }}" class="doc-preview__thumb">
                            @elseif ($mimeType === 'application/pdf')
                                <iframe src="data:{{ $mimeType }};base64,{{ $base64 }}" class="doc-preview__iframe"></iframe>
                            @endif
                            <a href="{{ URL::temporarySignedRoute('clients.document.view', now()->addSeconds(30), $user->id) }}"
                                target="_blank" class="btn-action btn-action--edit">Ver documento</a>
                        </div>
                    @else
                        <span class="form-group__hint">Sin documento registrado.</span>
                    @endif
                </div>

                <div class="form-group">
                    <label class="form-group__label">Cuenta de servicios</label>
                    @if ($userService->service_file && Storage::disk('local')->exists($userService->service_file))
                        @php
                            $mimeType2 = Storage::disk('local')->mimeType($userService->service_file);
                            $base642   = base64_encode(Storage::disk('local')->get($userService->service_file));
                        @endphp
                        <div class="doc-preview">
                            @if (Str::startsWith($mimeType2, 'image/'))
                                <img src="data:{{ $mimeType2 }};base64,{{ $base642 }}" class="doc-preview__thumb">
                            @elseif ($mimeType2 === 'application/pdf')
                                <iframe src="data:{{ $mimeType2 }};base64,{{ $base642 }}" class="doc-preview__iframe"></iframe>
                            @endif
                            <a href="{{ URL::temporarySignedRoute('clients.service_file.view', now()->addSeconds(30), $userService->id) }}"
                                target="_blank" class="btn-action btn-action--edit">Ver documento</a>
                        </div>
                    @else
                        <span class="form-group__hint">Sin documento registrado.</span>
                    @endif
                </div>

            </div>
        </div>

        {{-- BLOQUE 4: Contrato y portal --}}
        <div class="form-section">
            <h3 class="form-section__title">Contrato y portal</h3>
            <div class="form-grid">

                <div class="form-group">
                    <label class="form-group__label">Número de contrato</label>
                    <input type="text" class="form-group__input"
                        value="{{ $userService->contract->contract_number ?? 'Sin contrato' }}" disabled>
                </div>

                <div class="form-group">
                    <label class="form-group__label">Firma del contrato</label>
                    @if ($userService->contract && $userService->contract->signed_at)
                        <p class="form-group__hint">
                            Firmado el:
                            <strong>{{ \Carbon\Carbon::parse($userService->contract->signed_at)->format('d/m/Y H:i') }}</strong>
                        </p>
                        @if ($userService->contract->signature && \Storage::disk('local')->exists($userService->contract->signature))
                            <img class="pending-edit__signature-img"
                                src="data:image/png;base64,{{ base64_encode(\Storage::disk('local')->get($userService->contract->signature)) }}"
                                alt="Firma del cliente">
                        @endif
                    @else
                        <span class="form-group__hint">Sin firma registrada.</span>
                    @endif
                </div>

                <div class="form-group">
                    <label class="form-group__label">Acceso al portal</label>
                    @if ($userService->portal_enabled)
                        <span class="pending-edit__portal-status pending-edit__portal-status--active">
                            ✓ Portal habilitado
                        </span>
                    @else
                        <span class="pending-edit__portal-status pending-edit__portal-status--inactive">
                            Sin acceso
                        </span>
                    @endif
                </div>

            </div>
        </div>

        {{-- ACCIONES --}}
        <div class="form-actions">
            <button type="submit" class="btn-action btn-action--edit">Guardar</button>
        </div>

    </form>

    {{-- Restablecer contraseña --}}
    @if ($userService->portal_enabled)
        <div class="form-actions" style="margin-top: 0.5rem;">
            <form method="POST" action="{{ route('clients.reset_password', $user->id) }}">
                @csrf
                <button type="submit" class="btn-action btn-action--view">
                    <i data-lucide="key-round"></i> Restablecer contraseña
                </button>
            </form>
        </div>
    @endif

</x-app-layout>