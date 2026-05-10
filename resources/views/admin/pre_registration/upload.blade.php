<x-app-layout>
    <x-slot name="header">
        Subir documentos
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

    {{-- BLOQUE 1: Datos personales (solo lectura) --}}
    <div class="form-section">
        <h3 class="form-section__title">Datos personales</h3>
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

    {{-- BLOQUE 2: Datos de instalación (solo lectura) --}}
    <div class="form-section">
        <h3 class="form-section__title">Datos de instalación</h3>
        <div class="form-grid">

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
                <label class="form-group__label">Estado del servicio</label>
                <input type="text" class="form-group__input" value="{{ ucfirst($userService->service_status) }}" disabled>
            </div>

            <div class="form-group">
                <label class="form-group__label">Fecha de instalación</label>
                <input type="text" class="form-group__input"
                    value="{{ $userService->installation_date ? \Carbon\Carbon::parse($userService->installation_date)->format('d/m/Y') : 'Sin fecha' }}"
                    disabled>
            </div>

        </div>
    </div>

    {{-- BLOQUE 3: Documentos (editable) --}}
    <form method="POST" action="{{ route('pre_registration.upload_store', $user->id) }}"
        enctype="multipart/form-data">
        @csrf

        <div class="form-section">
            <h3 class="form-section__title">Documentos</h3>
            <div class="form-grid">

                {{-- Cédula --}}
                <div class="form-group">
                    <label for="document_file" class="form-group__label">Cédula / Pasaporte / Documento</label>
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
                    @endif
                    <input type="file" id="document_file" name="document_file" class="form-group__input"
                        accept="application/pdf,image/*">
                </div>

                {{-- Cuenta de servicios --}}
                <div class="form-group">
                    <label for="service_file" class="form-group__label">Cuenta de servicios</label>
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
                    @endif
                    <input type="file" id="service_file" name="service_file" class="form-group__input"
                        accept="application/pdf,image/*">
                </div>

            </div>
        </div>

        <div class="form-actions">
            <button type="submit" class="btn-action btn-action--edit">Guardar documentos</button>
        </div>

    </form>

</x-app-layout>