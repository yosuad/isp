<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="author" content="wiquiweb">
    <meta name="description" content="Formulario de registro para clientes de Cablenet">
    <meta property="og:title" content="Formulario Cablenet">
    <meta property="og:description" content="Registra tu información con Cablenet.">
    <meta property="og:image" content="{{ asset('assets/img/preview.jpg') }}">
    <title>Formulario Cablenet</title>
    <link rel="icon" href="{{ asset('assets/img/favicon.png') }}" type="image/x-icon">
    @vite(['resources/css/admin/clients/form.css', 'resources/js/app.js'])
</head>

<body class="form-page">
    <main class="form-wrapper" x-data="{
        paso: 1,
        labels: {
            'name': 'Nombre completo',
            'document_type': 'Tipo de documento',
            'document_number': 'Número de documento',
            'mobile': 'Celular',
            'email': 'Correo electrónico',
            'address': 'Dirección',
            'neighborhood': 'Barrio',
            'stratum': 'Estrato',
            'service_id': 'Servicio',
            'visit_schedule': 'Horario de visita',
        },
        siguiente(campos) {
            let primerError = null;
            campos.forEach(id => {
                const el = document.getElementById(id);
                if (!el.value.trim()) {
                    el.style.borderColor = 'var(--cn-error)';
                    if (!primerError) primerError = el;
                } else {
                    el.style.borderColor = '';
                }
            });
            if (primerError) {
                const nombre = this.labels[primerError.id] || primerError.id;
                Swal.fire({
                    icon: 'warning',
                    title: 'Campo requerido',
                    text: 'El campo ' + nombre + ' es obligatorio.',
                    confirmButtonColor: '#0064B2',
                });
                return;
            }
            this.paso++;
        }
    }">

        {{-- Branding --}}
        <div class="form__brand">
            <img src="{{ asset('assets/img/logo.png') }}" alt="Cable Net" class="form__brand-logo">
        </div>

        <header class="form__header">
            <h1 class="form__title">Formulario de Registro</h1>
            <p class="form__intro">
                Este formulario es para solicitar los servicios de CableNet.
                Por favor, completa la información requerida para que podamos atender
                tu solicitud lo antes posible.
            </p>
        </header>

        @if (session('success'))
            <div class="alert alert--success" style="text-align: center;">
                {{ session('success') }}
                <p style="font-size: 0.85rem; margin-top: 0.5rem;">
                    Serás redirigido en <span id="countdown">10</span> segundos...
                </p>
            </div>
        @else
            @if ($errors->any())
                <div class="alert alert--error">
                    <ul class="alert__list">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <ol class="stepper" aria-label="Progreso del formulario">
                <li class="stepper__item" :class="{ 'is-active': paso >= 1, 'is-current': paso === 1 }">
                    <span class="stepper__bullet">1</span>
                    <span class="stepper__label">Datos personales</span>
                </li>
                <li class="stepper__line" :class="{ 'is-active': paso >= 2 }"></li>
                <li class="stepper__item" :class="{ 'is-active': paso >= 2, 'is-current': paso === 2 }">
                    <span class="stepper__bullet">2</span>
                    <span class="stepper__label">Servicio</span>
                </li>
                <li class="stepper__line" :class="{ 'is-active': paso >= 3 }"></li>
                <li class="stepper__item" :class="{ 'is-active': paso >= 3, 'is-current': paso === 3 }">
                    <span class="stepper__bullet">3</span>
                    <span class="stepper__label">Referencia</span>
                </li>
            </ol>

            <form action="{{ route('public_clients.store') }}" method="POST" class="form" novalidate>
                @csrf

                {{-- Paso 1 --}}
                <section class="form__step" x-show="paso === 1" x-transition>

                    <div class="form__group">
                        <label for="name" class="form__label">Nombre completo</label>
                        <input type="text" id="name" name="name" class="form__input"
                            value="{{ old('name') }}">
                    </div>

                    <div class="form__group">
                        <label for="document_type" class="form__label">Tipo de documento</label>
                        <select id="document_type" name="document_type" class="form__input">
                            <option value="" disabled selected>Seleccione una opción</option>
                            <option value="Cédula" {{ old('document_type') == 'Cédula' ? 'selected' : '' }}>Cédula
                            </option>
                            <option value="Pasaporte" {{ old('document_type') == 'Pasaporte' ? 'selected' : '' }}>
                                Pasaporte</option>
                            <option value="Cédula de extranjería"
                                {{ old('document_type') == 'Cédula de extranjería' ? 'selected' : '' }}>Cédula de
                                extranjería</option>
                            <option value="PPT" {{ old('document_type') == 'PPT' ? 'selected' : '' }}>PPT</option>
                        </select>
                    </div>

                    <div class="form__group">
                        <label for="document_number" class="form__label">Número de documento</label>
                        <input type="text" id="document_number" name="document_number" class="form__input"
                            value="{{ old('document_number') }}">
                    </div>

                    <div class="form__group">
                        <label for="mobile" class="form__label">Celular</label>
                        <input type="tel" id="mobile" name="mobile" class="form__input"
                            value="{{ old('mobile') }}">
                    </div>

                    <div class="form__group">
                        <label for="phone" class="form__label">Teléfono</label>
                        <input type="tel" id="phone" name="phone" class="form__input"
                            value="{{ old('phone') }}">
                    </div>

                    <div class="form__group">
                        <label for="email" class="form__label">Correo electrónico</label>
                        <input type="email" id="email" name="email" class="form__input"
                            value="{{ old('email') }}">
                    </div>

                    <div class="form__actions form__actions--end">
                        <button type="button" class="btn btn--primary"
                            @click="siguiente(['name', 'document_type', 'document_number', 'mobile', 'email'])">
                            Siguiente →
                        </button>
                    </div>
                </section>

                {{-- Paso 2 --}}
                <section class="form__step" x-show="paso === 2" x-transition style="display:none;">

                    <div class="form__group">
                        <label for="address" class="form__label">Dirección</label>
                        <input type="text" id="address" name="address" class="form__input"
                            value="{{ old('address') }}">
                    </div>

                    <div class="form__group">
                        <label for="neighborhood" class="form__label">Barrio</label>
                        <input type="text" id="neighborhood" name="neighborhood" class="form__input"
                            value="{{ old('neighborhood') }}">
                    </div>

                    <div class="form__group">
                        <label for="stratum" class="form__label">Estrato</label>
                        <select id="stratum" name="stratum" class="form__input">
                            <option value="" disabled selected>Seleccione una opción</option>
                            <option value="1-3" {{ old('stratum') == '1-3' ? 'selected' : '' }}>Estrato 1, 2 o 3
                            </option>
                            <option value="4-6" {{ old('stratum') == '4-6' ? 'selected' : '' }}>Estrato 4, 5 o 6
                            </option>
                        </select>
                    </div>

                    <div class="form__group">
                        <label for="service_id" class="form__label">Servicio</label>
                        <select id="service_id" name="service_id" class="form__input">
                            <option value="" disabled selected>Seleccione una opción</option>
                            @foreach ($services as $service)
                                <option value="{{ $service->id }}"
                                    {{ old('service_id') == $service->id ? 'selected' : '' }}>
                                    {{ $service->name }}
                                    @if ($service->prices->isNotEmpty())
                                        — ${{ number_format($service->prices->first()->price, 0, ',', '.') }}
                                    @endif
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div class="form__group">
                        <label for="visit_schedule" class="form__label">Horario de visita</label>
                        <select id="visit_schedule" name="visit_schedule" class="form__input">
                            <option value="" disabled selected>Seleccione una opción</option>
                            <option value="am" {{ old('visit_schedule') == 'am' ? 'selected' : '' }}>7 am a 12 pm
                            </option>
                            <option value="pm" {{ old('visit_schedule') == 'pm' ? 'selected' : '' }}>12 pm a 4 pm
                            </option>
                        </select>
                    </div>

                    <div class="form__actions form__actions--split">
                        <button type="button" class="btn btn--ghost" @click="paso = 1">← Anterior</button>
                        <button type="button" class="btn btn--primary"
                            @click="
                                const addr = document.getElementById('address');
                                if (addr.value.trim() && !/\d/.test(addr.value)) {
                                    addr.style.borderColor = 'var(--cn-error)';
                                    Swal.fire({
                                        icon: 'warning',
                                        title: 'Dirección inválida',
                                        text: 'La dirección debe ser real.',
                                        confirmButtonColor: '#0064B2',
                                    });
                                    return;
                                }
                                siguiente(['address', 'neighborhood', 'stratum', 'service_id', 'visit_schedule']);
                            ">
                            Siguiente →
                        </button>
                    </div>
                </section>

                {{-- Paso 3 --}}
                <section class="form__step" x-show="paso === 3" x-transition style="display:none;">

                    <div class="form__group">
                        <label for="ref_nombre" class="form__label">Nombre de referencia</label>
                        <input type="text" id="ref_nombre" name="ref_nombre" class="form__input"
                            value="{{ old('ref_nombre') }}">
                    </div>

                    <div class="form__group">
                        <label for="ref_telefono" class="form__label">Teléfono de referencia</label>
                        <input type="tel" id="ref_telefono" name="ref_telefono" class="form__input"
                            value="{{ old('ref_telefono') }}">
                    </div>

                    <div class="form__actions form__actions--split">
                        <button type="button" class="btn btn--ghost" @click="paso = 2">← Anterior</button>
                        <button type="submit" class="btn btn--primary"
                            @click.prevent="
                                const refTel = document.getElementById('ref_telefono');
                                if (refTel && refTel.value.trim() && !/^\d+$/.test(refTel.value)) {
                                    Swal.fire({
                                        icon: 'warning',
                                        title: 'Teléfono inválido',
                                        text: 'El teléfono de referencia debe contener solo números.',
                                        confirmButtonColor: '#0064B2',
                                    });
                                    return;
                                }
                                $el.closest('form').submit();
                            ">
                            Enviar información
                        </button>
                    </div>
                </section>

            </form>

        @endif

    </main>

    @if (session('redirect_url'))
        <script>
            let seconds = 10;
            const countdown = document.getElementById('countdown');
            const interval = setInterval(() => {
                seconds--;
                countdown.textContent = seconds;
                if (seconds <= 0) {
                    clearInterval(interval);
                    window.location.href = '{{ session('redirect_url') }}';
                }
            }, 1000);
        </script>
    @endif

    @vite('resources/js/forms/validate-form.js')

</body>

</html>
