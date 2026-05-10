<p align="center">
  <img src="https://raw.githubusercontent.com/laravel/art/master/logo-lockup/5%20SVG/2%20CMYK/1%20Full%20Color/laravel-logolockup-cmyk-red.svg" width="400" alt="Laravel Logo">
</p>

<p align="center">
  <a href="https://github.com/laravel/framework/actions"><img src="https://github.com/laravel/framework/workflows/tests/badge.svg" alt="Build Status"></a>
  <a href="https://packagist.org/packages/laravel/framework"><img src="https://img.shields.io/packagist/dt/laravel/framework" alt="Total Downloads"></a>
  <a href="https://packagist.org/packages/laravel/framework"><img src="https://img.shields.io/packagist/v/laravel/framework" alt="Latest Stable Version"></a>
  <a href="https://img.shields.io/badge/license-MIT-blue.svg" alt="License"></a>
</p>

---

# 📡 Sistema de Gestión — Cable Net

Sistema desarrollado con **Laravel 12** para administrar clientes, servicios de internet, pagos y solicitudes técnicas.

- Registro público de clientes (formulario de preinscripción)
- Gestión de preinscritos, clientes activos y pendientes
- Control de servicios contratados con historial de precios
- Registro de pagos y solicitudes técnicas
- Panel de administración con roles y permisos

---

## 🔐 Autenticación y Roles

### Laravel Breeze
Starter kit oficial para autenticación. Incluye login, recuperación de contraseña y panel básico de usuario.

### Spatie Laravel Permission
Manejo de roles y permisos del equipo interno.

| Rol | Descripción |
|-----|-------------|
| `Administrador` | Control total del sistema |
| `Cajera` | Registra clientes y pagos |
| `Técnico` | Gestiona solicitudes de instalación y revisión |
| `Cliente` | Solo visualiza su propio servicio |

---

## 🎨 Íconos — Lucide Icons

El sistema utiliza **Lucide Icons** como librería de íconos de interfaz. Se instala vía npm y se inicializa en `resources/js/app.js`.

```js
import { createIcons, icons } from 'lucide';
document.addEventListener('DOMContentLoaded', () => createIcons({ icons }));
```


## 🔔 Alertas — SweetAlert2

El sistema utiliza **SweetAlert2** para mostrar alertas y confirmaciones. Se instala vía npm y se inicializa en `resources/js/app.js`.

```js
import Swal from 'sweetalert2';
window.Swal = Swal;
```

Las alertas de sesión de Laravel se manejan en `resources/js/alerts.js`.

---

## 🗄️ Estructura de Base de Datos

---

## 👥 Tabla `users`

Contiene todos los usuarios del sistema: clientes, técnicos, cajeras y administradores.

| Campo | Descripción |
|------|------------|
| `id` | ID del usuario |
| `name` | Nombre completo |
| `email` | Correo electrónico único |
| `password` | Contraseña encriptada (nullable para clientes) |
| `document_type` | Tipo de documento (Cédula, Pasaporte, Cédula de extranjería, PPT) |
| `document_number` | Número de documento único |
| `document_file` | Ruta del documento PDF |
| `phone` | Teléfono fijo |
| `mobile` | Celular |
| `role_label` | Etiqueta personalizada del rol (ej: Cajera 2, Técnico Zona Norte) |
| `created_at` / `updated_at` | Fechas automáticas |

> ⚙️ Los roles y permisos se gestionan con **Spatie Laravel Permission**.

---

## 💼 Tabla `services`

Define los tipos de servicios ofrecidos por la empresa.

| Campo | Descripción |
|------|------------|
| `id` | ID del servicio |
| `name` | Nombre del servicio (50 Megas, 100 Megas, Otro) |
| `speed` | Velocidad del servicio |
| `created_at` / `updated_at` | Fechas automáticas |

---

## 💰 Tabla `service_prices`

Define los precios vigentes de los servicios. Permite actualizar precios sin modificar historiales anteriores.

| Campo | Descripción |
|------|------------|
| `id` | ID del registro |
| `price` | Precio del servicio |
| `created_at` / `updated_at` | Fechas automáticas |

> 📌 Esta tabla se usa como **referencia de precios** para nuevos contratos. El precio vigente es el más reciente.

---

## 🏠 Tabla `user_services`

Relaciona a los usuarios con los servicios contratados.

| Campo | Descripción |
|------|------------|
| `id` | ID del registro |
| `user_id` | Cliente (`users.id`) |
| `service_id` | Servicio (`services.id`) |
| `service_price_id` | Precio (`service_prices.id`) |
| `address` | Dirección de instalación |
| `estrato` | Estrato socioeconómico |
| `barrio` | Barrio de instalación |
| `horario_visita` | Horario preferido para la visita técnica |
| `installation_date` | Fecha de instalación |
| `service_status` | Estado (`pendiente`, `activo`, `suspendido`, `retirado`) |
| `discount` | Descuento aplicado |
| `discount_months` | Meses que dura el descuento |
| `service_file` | Documento del servicio (PDF) |
| `created_at` / `updated_at` | Fechas automáticas |

> 📌 El precio se referencia desde `service_prices` para conservar el historial aunque el precio cambie en el futuro.

---

## 📞 Tabla `service_references`

Almacena los contactos de referencia para cada servicio contratado.

| Campo | Descripción |
|------|------------|
| `id` | ID del registro |
| `user_service_id` | Servicio (`user_services.id`) |
| `name` | Nombre de la referencia |
| `phone` | Teléfono de la referencia |
| `created_at` / `updated_at` | Fechas automáticas |

---

## 💳 Tabla `payments`

Registra los pagos realizados por los clientes.

| Campo | Descripción |
|------|------------|
| `id` | ID del pago |
| `user_service_id` | Servicio pagado (`user_services.id`) |
| `cashier_id` | Cajera que registró el pago — nullable (`users.id`) |
| `payment_source` | Medio o banco de pago |
| `payment_code` | Código único del pago |
| `payment_date` | Fecha del pago |
| `amount_paid` | Valor pagado |
| `created_at` / `updated_at` | Fechas automáticas |

> 💡 `cashier_id` es `NULL` cuando el pago es automático.

---

## 🧰 Tabla `service_requests`

Registra solicitudes técnicas y administrativas sobre un servicio.

| Campo | Descripción |
|------|------------|
| `id` | ID de la solicitud |
| `user_service_id` | Servicio del usuario (`user_services.id`) |
| `type` | Tipo (`instalacion`, `revision`, `traslado`, `suspension`, `reinstalacion`, `cancelacion`) |
| `request_status` | Estado (`pendiente`, `en_proceso`, `completado`, `cancelado`) |
| `resolved_at` | Fecha y hora de resolución |
| `note` | Observaciones del técnico o cliente |
| `created_at` / `updated_at` | Fechas automáticas |

---

## 👷 Tabla `service_request_technicians`

Tabla pivote para asignar técnicos a una solicitud.

| Campo | Descripción |
|------|------------|
| `id` | ID |
| `service_request_id` | Solicitud (`service_requests.id`) |
| `technician_id` | Técnico (`users.id`) |
| `created_at` / `updated_at` | Fechas automáticas |

> Una solicitud puede tener **uno o varios técnicos** asignados.

---

## 🔗 Relaciones entre tablas

```plaintext
users
 ├── user_services
 │     ├── service_references
 │     ├── payments
 │     └── service_requests
 │            └── service_request_technicians → users (técnicos)
 └── payments (cashier_id)

services → user_services
service_prices → user_services
```

---

## 🛑 Notas de negocio

- La administradora es quien cierra los procesos.
- **Preinscrito**: usuario registrado sin servicio asignado aún.
- **Pendiente**: usuario con servicio asignado pendiente de instalación u otra solicitud.
- **Activo**: servicio instalado y funcionando.
- **Retirado**: el cliente devolvió la ONU y el servicio fue dado de baja en el sistema.
- El sistema está preparado para expansión futura (auditoría, métricas, control técnico).

---

## 🚀 Instalación

```bash
composer install
cp .env.example .env
php artisan key:generate
php artisan migrate --seed
npm install
npm run dev
```