/* ========= Carga AlpineJS y lo inicializa ========= */
import Alpine from 'alpinejs';

window.Alpine = Alpine;
Alpine.start();

/* ========= SweetAlert2 ========= */
import Swal from 'sweetalert2';
window.Swal = Swal;

/* ========= SweetAlert2 — alertas desde sesión Laravel ========= */
import './alerts.js';

/* ========= IMPORTAR JS ADMIN ========= */
import './admin/pre_registration_edit.js';

/* ========= IMPORTAR JS PORTAL ========= */
import './portal/contract.js';


/* ========= Lucide icons ========= */
import { createIcons, icons } from 'lucide';
document.addEventListener('DOMContentLoaded', () => createIcons({ icons }));

/* ========= Estilos globales ========= */
import '../css/app.css';



/* ========= Componentes ========= */
import '../css/admin/tables.css';
import '../css/admin/dashboard.css';
import '../css/admin/pre_registration/index.css';
import '../css/admin/pre_registration/edit.css';
import '../css/admin/pending/edit.css';
import '../css/admin/pending/review.css';
import '../css/admin/reports/index.css';

/* ========= PORTAL ========= */
import '../css/portal/contract.css';