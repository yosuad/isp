/**
 * pre_registration_edit.js
 * Validación del formulario de edición de preinscritos.
 * Antes de guardar verifica que si el estado cambia de 'preinscrito',
 * el usuario tenga todos los documentos y datos requeridos.
 */
document.addEventListener('DOMContentLoaded', function () {

    // Si no existe el botón guardar, salir (evita errores en otras páginas)
    const btn = document.getElementById('btn-guardar');
    if (!btn) return;

    btn.addEventListener('click', function () {

        // Estado actual del servicio seleccionado
        const status = document.getElementById('service_status').value;

        // Documentos ya guardados en BD (vienen por data-* del botón)
        const docFile     = btn.dataset.docFile;
        const serviceFile = btn.dataset.serviceFile;

        // Documentos recién seleccionados en el input file
        const docFileInput     = document.getElementById('document_file').files.length > 0;
        const serviceFileInput = document.getElementById('service_file').files.length > 0;

        // Otros campos requeridos para cambiar de estado
        const instDate     = document.getElementById('installation_date').value;
        const neighborhood = document.getElementById('neighborhood').value;
        const stratum      = document.getElementById('stratum').value;

        // Solo validar si el estado NO es preinscrito
        if (status !== 'preinscrito') {
            let faltantes = [];

            if (!docFile && !docFileInput)         faltantes.push('Cédula o documento de identidad');
            if (!serviceFile && !serviceFileInput) faltantes.push('Cuenta de servicios');
            if (!instDate)                         faltantes.push('Fecha de instalación');
            if (!neighborhood)                     faltantes.push('Barrio');
            if (!stratum)                          faltantes.push('Estrato');

            if (faltantes.length > 0) {
                Swal.fire({
                    icon: 'warning',
                    title: 'Faltan datos requeridos',
                    html: 'Para cambiar el estado necesitas:<br><strong>' + faltantes.join('<br>') + '</strong>',
                    confirmButtonColor: '#0064B2',
                });
                return;
            }
        }

        // Enviar el formulario respetando el @method('PUT')
        document.getElementById('form-preinscrito').requestSubmit();
    });
});