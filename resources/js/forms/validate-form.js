// resources/js/forms/validate-form.js

// Capitalizar la primera letra de cada palabra
function capitalizeName(name) {
    return name
        .split(' ')
        .map(word => word.charAt(0).toUpperCase() + word.slice(1).toLowerCase())
        .join(' ');
}

// Permitir solo números
function allowOnlyNumbers(event) {
    const key = String.fromCharCode(event.keyCode || event.which);
    if (!/^[0-9]+$/.test(key)) {
        event.preventDefault();
    }
}

// Bloquear pegado de no números
function handlePaste(event) {
    const pasteData = (event.clipboardData || window.clipboardData).getData('text');
    if (!/^\d+$/.test(pasteData)) {
        event.preventDefault();
    }
}

document.addEventListener('DOMContentLoaded', function () {

    const nameInput           = document.getElementById('name');
    const documentTypeSelect  = document.getElementById('document_type');
    const documentNumberInput = document.getElementById('document_number');
    const mobileInput         = document.getElementById('mobile');
    const phoneInput          = document.getElementById('phone');
    const addressInput        = document.getElementById('address');
    const refTelefonoInput    = document.getElementById('ref_telefono');

    // Capitalizar nombre
    if (nameInput) {
        nameInput.addEventListener('input', function () {
            nameInput.value = capitalizeName(nameInput.value);
        });
    }

    // Solo números en celular y teléfono
    if (mobileInput) {
        mobileInput.addEventListener('keypress', allowOnlyNumbers);
        mobileInput.addEventListener('paste', handlePaste);
    }

    if (phoneInput) {
        phoneInput.addEventListener('keypress', allowOnlyNumbers);
        phoneInput.addEventListener('paste', handlePaste);
    }

    // Solo números en teléfono de referencia
    if (refTelefonoInput) {
        refTelefonoInput.addEventListener('keypress', allowOnlyNumbers);
        refTelefonoInput.addEventListener('paste', handlePaste);
    }

    // Validación dinámica según tipo de documento
    let primeraCarga = true;

    function updateDocumentValidation() {
        if (!documentTypeSelect || !documentNumberInput) return;

        const soloNumeros = ['Cédula', 'Cédula de extranjería'];

        // Solo limpiar si el usuario cambió el tipo manualmente
        if (!primeraCarga) {
            documentNumberInput.value = '';
        }
        primeraCarga = false;

        if (soloNumeros.includes(documentTypeSelect.value)) {
            documentNumberInput.addEventListener('keypress', allowOnlyNumbers);
            documentNumberInput.addEventListener('paste', handlePaste);
        } else {
            documentNumberInput.removeEventListener('keypress', allowOnlyNumbers);
            documentNumberInput.removeEventListener('paste', handlePaste);
        }
    }

    if (documentTypeSelect) {
        documentTypeSelect.addEventListener('change', updateDocumentValidation);
        updateDocumentValidation();
    }

    // Validación de dirección
    if (addressInput) {
        addressInput.addEventListener('keypress', function (event) {
            const key = event.key;
            if (!/^[a-zA-ZáéíóúÁÉÍÓÚñÑ0-9\s#\-\.]$/.test(key)) {
                event.preventDefault();
            }
        });

        addressInput.addEventListener('paste', function (event) {
            const pasteData = (event.clipboardData || window.clipboardData).getData('text');
            if (!/^[a-zA-ZáéíóúÁÉÍÓÚñÑ0-9\s#\-\.]+$/.test(pasteData)) {
                event.preventDefault();
            }
        });

        addressInput.addEventListener('input', function () {
            addressInput.value = addressInput.value.replace(/[^a-zA-ZáéíóúÁÉÍÓÚñÑ0-9\s#\-\.]/g, '');
        });

        addressInput.addEventListener('blur', function () {
            const valor = addressInput.value.trim();
            if (valor && !/\d/.test(valor)) {
                addressInput.style.borderColor = 'var(--color-danger)';
                addressInput.title = 'La dirección debe contener al menos un número.';
            } else {
                addressInput.style.borderColor = '';
                addressInput.title = '';
            }
        });
    }

    // Validar al enviar el formulario
    const form = document.querySelector('form');

    if (form) {
        form.addEventListener('submit', function (event) {
            let valido = true;
            let mensaje = '';

            if (addressInput && addressInput.value.trim() && !/\d/.test(addressInput.value)) {
                addressInput.style.borderColor = 'var(--color-danger)';
                valido = false;
                mensaje = 'La dirección debe ser real.';
            }

            if (!valido) {
                event.preventDefault();

                if (typeof Swal !== 'undefined') {
                    Swal.fire({
                        icon: 'warning',
                        title: 'Revisa el formulario',
                        text: mensaje,
                        confirmButtonColor: '#0064B2',
                    });
                } else {
                    alert(mensaje);
                }
            }
        });
    }

});