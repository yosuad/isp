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
        $user = $userService->user;
    @endphp

    <form id="form-pending" method="POST" action="{{ route('pending.update_client', $serviceRequest->id) }}"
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
                    <label class="form-group__label">Fecha de instalación</label>
                    <input type="text" class="form-group__input"
                        value="{{ $userService->activated_at ? \Carbon\Carbon::parse($userService->activated_at)->format('d/m/Y') : 'Sin fecha' }}"
                        disabled>
                </div>


                <div class="form-group">
                    <label for="address" class="form-group__label">Dirección</label>
                    <input type="text" id="address" name="address" class="form-group__input"
                        value="{{ old('address', $userService->address) }}" required>
                </div>

                <div class="form-group">
                    <label for="neighborhood" class="form-group__label">Barrio</label>
                    <input type="text" id="neighborhood" name="neighborhood" class="form-group__input"
                        value="{{ old('neighborhood', $userService->neighborhood) }}">
                </div>

                <div class="form-group">
                    <label for="stratum" class="form-group__label">Estrato</label>
                    <select id="stratum" name="stratum" class="form-group__input">
                        <option value="" disabled>Seleccione una opción</option>
                        <option value="1-3" {{ old('stratum', $userService->stratum) == '1-3' ? 'selected' : '' }}>
                            Estrato 1, 2 o 3</option>
                        <option value="4-6" {{ old('stratum', $userService->stratum) == '4-6' ? 'selected' : '' }}>
                            Estrato 4, 5 o 6</option>
                    </select>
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
                        <option value="am"
                            {{ old('visit_schedule', $userService->visit_schedule) == 'am' ? 'selected' : '' }}>7 am a
                            12 pm</option>
                        <option value="pm"
                            {{ old('visit_schedule', $userService->visit_schedule) == 'pm' ? 'selected' : '' }}>12 pm a
                            4 pm</option>
                    </select>
                </div>

            </div>
        </div>

        {{-- BLOQUE 3: Referencia personal --}}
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

                <div class="form-group">
                    <label for="document_file" class="form-group__label">Cédula / Pasaporte / Documento</label>
                    @if ($user->document_file && Storage::disk('local')->exists($user->document_file))
                        @php
                            $mimeType = Storage::disk('local')->mimeType($user->document_file);
                            $base64 = base64_encode(Storage::disk('local')->get($user->document_file));
                        @endphp
                        <div class="doc-preview">
                            @if (Str::startsWith($mimeType, 'image/'))
                                <img src="data:{{ $mimeType }};base64,{{ $base64 }}"
                                    class="doc-preview__thumb">
                            @elseif ($mimeType === 'application/pdf')
                                <iframe src="data:{{ $mimeType }};base64,{{ $base64 }}"
                                    class="doc-preview__iframe"></iframe>
                            @endif
                            <a href="{{ URL::temporarySignedRoute('clients.document.view', now()->addSeconds(30), $user->id) }}"
                                target="_blank" class="btn-action btn-action--edit">Ver documento</a>
                        </div>
                    @endif
                    <input type="file" id="document_file" name="document_file" class="form-group__input"
                        accept="application/pdf,image/*">
                </div>

                <div class="form-group">
                    <label for="service_file" class="form-group__label">Cuenta de servicios</label>
                    @if ($userService->service_file && Storage::disk('local')->exists($userService->service_file))
                        @php
                            $mimeType2 = Storage::disk('local')->mimeType($userService->service_file);
                            $base642 = base64_encode(Storage::disk('local')->get($userService->service_file));
                        @endphp
                        <div class="doc-preview">
                            @if (Str::startsWith($mimeType2, 'image/'))
                                <img src="data:{{ $mimeType2 }};base64,{{ $base642 }}"
                                    class="doc-preview__thumb">
                            @elseif ($mimeType2 === 'application/pdf')
                                <iframe src="data:{{ $mimeType2 }};base64,{{ $base642 }}"
                                    class="doc-preview__iframe"></iframe>
                            @endif
                            <a href="{{ URL::temporarySignedRoute('clients.service_file.view', now()->addSeconds(30), $userService->id) }}"
                                target="_blank" class="btn-action btn-action--edit">Ver documento</a>
                        </div>
                    @endif
                    <input type="file" id="service_file" name="service_file" class="form-group__input"
                        accept="application/pdf,image/*">
                </div>

            </div>
        </div>

        {{-- BLOQUE 5: Contrato y portal --}}
        <div class="form-section">
            <h3 class="form-section__title">Contrato y portal</h3>
            <div class="form-grid">

                <div class="form-group">
                    <label for="contract_number" class="form-group__label">Número de contrato</label>
                    <input type="text" id="contract_number" name="contract_number" class="form-group__input"
                        value="{{ old('contract_number', $userService->contract->contract_number ?? '') }}"
                        placeholder="Ej: CNT-2024-001">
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
                        <button type="button" class="btn-action btn-action--delete"
                            onclick="document.getElementById('form-clear-signature').submit()">
                            <i data-lucide="x"></i> Limpiar firma
                        </button>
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
            <input type="hidden" id="input-reprogramar" name="reprogramar" value="">
            <button type="submit" class="btn-action btn-action--edit">Guardar</button>
        </div>

    </form>

    {{-- FORMS FUERA DEL FORM PRINCIPAL --}}

    @if ($userService->contract && $userService->contract->signed_at)
        <form id="form-clear-signature" method="POST"
            action="{{ route('pending.clear_signature', $serviceRequest->id) }}">
            @csrf
        </form>
    @endif

    <div class="form-actions" style="margin-top: 0.5rem; gap: 0.5rem;">

        {{-- Permitir firmar --}}
        @if (!$userService->portal_enabled)
            <form method="POST" action="{{ route('pending.enable_portal', $serviceRequest->id) }}">
                @csrf
                <button type="submit" class="btn-action btn-action--edit">
                    <i data-lucide="unlock"></i> Permitir firmar
                </button>
            </form>
        @endif

        {{-- Restablecer contraseña --}}
        @if ($userService->portal_enabled)
            <form method="POST" action="{{ route('pending.reset_password', $serviceRequest->id) }}">
                @csrf
                <button type="submit" class="btn-action btn-action--view">
                    <i data-lucide="key-round"></i> Restablecer contraseña
                </button>
            </form>
        @endif

    </div>

</x-app-layout>
