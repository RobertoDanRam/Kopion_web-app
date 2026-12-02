# Kopion & La Capital del Café - Web App

---

## 🇪🇸 Descripción del Proyecto y Contexto del Negocio

### Problemática de Negocio
Las sucursales de papelería **"Kopion"** (ubicadas en planteles del IPN como CECyT 1, ESCA Santo Tomás y ESE) junto con la cafetería **"La Capital del Café"** enfrentaban retos operativos complejos debido a la falta de un sistema digital unificado:

1. **Falta de Control de Inventario y Fuga de Insumos:** Inexistencia de un catálogo estandarizado entre papelería y cafetería. Además, no se distinguía entre productos para venta directa (cuadernos, café, USBs) e insumos de uso interno (Fabuloso, diurex, franelas), lo que dificultaba la conciliación de stock.
2. **Saturación y Desorden en Impresiones (WhatsApp):** El envío de archivos para impresión mediante aplicaciones informales como WhatsApp provocaba pérdidas de documentos, cuellos de botella en horarios pico y falta de privacidad para los alumnos.
3. **Gestión Descentralizada e Ineficiente:** La gerencia/dirección no contaba con un mecanismo en tiempo real para autorizar compras, verificar la asistencia del personal en cada plantel ni auditar vales de caja o adelantos de sueldo.

### Solución Implementada
Esta plataforma web (desarrollada en **Laravel** con base de datos **MySQL**) actúa como el núcleo del sistema operativo dual:
* **Inventario Inteligente:** Registro separado de insumos internos vs. productos de venta con trazabilidad de movimientos de stock.
* **Módulo Smart-Print:** Cola de impresión ordenada que vincula directamente los pedidos de los clientes con el detalle de la orden.
* **Aprobación en Un Clic ("One-Click Approval"):** Interfaz para que empleados soliciten entradas de mercancía o vales de pago y la dirección general los valide remotamente.
* **Control Operativo:** Checador digital de asistencia (*attendances*) y asignación de roles/tareas de mantenimiento por sucursal.

---

## 🇬🇧 Project Description & Business Context

### Business Problem Statement
The stationery branches of **"Kopion"** (located near IPN campuses: CECyT 1, ESCA Santo Tomás, ESE) and the cafeteria **"La Capital del Café"** faced severe operational challenges due to the absence of a unified management system:

1. **Inventory Discrepancies & Internal Supply Tracking:** Lack of a standardized catalog across stationery and cafeteria operations. Moreover, there was no distinction between retail products (notebooks, coffee, tech accessories) and internal store supplies (cleaning products, tape, cloths), hindering stock accuracy.
2. **Print Queue Bottlenecks via WhatsApp:** Receiving printing jobs informally through WhatsApp led to lost files, privacy risks, and long waiting lines during rush hours.
3. **Lack of Remote Auditing & Control:** Management lacked a real-time system to approve inventory restocks, verify employee clock-ins across branches, or audit petty cash and supplier payment vouchers.

### Implemented Solution
This web application (built with **Laravel** and **MySQL**) serves as the core backend of the dual-stack operational environment:
* **Smart Inventory Management:** Clear distinction between internal supplies and retail products, backed by audit-trail history.
* **Smart-Print Engine:** Structured print queue tied directly to order details and customer requests.
* **One-Click Managerial Approval:** Decentralized workflow allowing store staff to request restocks or vouchers, validated remotely by management.
* **Store Operations Hub:** Digital employee attendance clock-in/out system and scheduled store maintenance tasks.

---

## 📐 Entity-Relationship Diagram / Diagrama Entidad-Relación

<img width="8192" height="4855" alt="ER diagram" src="https://github.com/user-attachments/assets/2983a7ca-50c9-46f1-8b37-ceaced75f5f1" />

--- 

---

## 🇪🇸 Funcionalidad del Backend (API REST)

Se desarrolló una API RESTful para la gestión centralizada de **Usuarios** y **Órdenes**, implementando operaciones CRUD completas. El backend cuenta con validación estricta de datos, mapeo de roles y borrado lógico (Soft Deletes) para preservar el historial de transacciones sin destruir registros físicos en la base de datos.

### Endpoints Disponibles

| Método | Endpoint | Propósito |
|---|---|---|
| **POST** | `/api/users` | Registra un nuevo usuario en el sistema validando su rol y tipo de cliente. |
| **POST** | `/api/orders` | Crea una nueva orden vinculada a un usuario, empleado y sucursal. |
| **GET** | `/api/orders/{id}` | Recupera los detalles específicos de una orden activa. |
| **PUT** | `/api/orders/{id}` | Actualiza la información de una orden (ej. cambiar el estado a "Completado"). |
| **DELETE** | `/api/orders/{id}` | Ejecuta un borrado lógico (Soft Delete) archivando la orden por seguridad. |
| **GET** | `/api/orders/archived` | Devuelve la lista de todas las órdenes que han sido archivadas (borrado lógico). |

---

## 🇬🇧 Backend Functionality (REST API)

A RESTful API was developed for the centralized management of **Users** and **Orders**, implementing full CRUD operations. The backend features strict data validation, role mapping, and logical deletion (Soft Deletes) to preserve transaction history without permanently destroying database rows.

### Available API Endpoints

| Method | Endpoint | Purpose |
|---|---|---|
| **POST** | `/api/users` | Registers a new user in the system, validating role and customer type. |
| **POST** | `/api/orders` | Creates a new order linked to a specific user, employee, and branch. |
| **GET** | `/api/orders/{id}` | Retrieves the specific details of an active order. |
| **PUT** | `/api/orders/{id}` | Updates an existing order's information (e.g., changing status to "Completed"). |
| **DELETE** | `/api/orders/{id}` | Executes a soft delete, archiving the order for data integrity and security. |
| **GET** | `/api/orders/archived` | Fetches a list of all soft-deleted (archived) orders. |

---

---

## 🇪🇸 Tecnologías Utilizadas

* **Backend:** PHP 8.3+ (rama 8.x), Laravel 13 y Eloquent ORM.
* **Base de datos:** SQLite por defecto. MySQL puede configurarse mediante `.env`.
* **Frontend:** Plantillas Blade, Vue 3 para el rastreo de órdenes, Bootstrap 5, Sass y Tailwind CSS cargado vía CDN en vistas seleccionadas.
* **Herramientas de compilación:** Vite 8, Node.js y npm.
* **Autenticación y seguridad:** Autenticación por sesiones de Laravel, control de acceso basado en roles (RBAC), protección CSRF y limitación de peticiones (*rate limiting*) en el endpoint público de rastreo.
* **Gestión de datos:** Borrado lógico (*Eloquent Soft Deletes*) para órdenes.
* **Pruebas y estilo de código:** PHPUnit 12 y Laravel Pint.

## 🇬🇧 Technologies Used

* **Backend:** PHP 8.3+ (8.x series), Laravel 13, and Eloquent ORM.
* **Database:** SQLite by default. MySQL can be configured through `.env`.
* **Frontend:** Blade templates, Vue 3 for order tracking, Bootstrap 5, Sass, and Tailwind CSS loaded via CDN in selected views.
* **Build tools:** Vite 8, Node.js, and npm.
* **Authentication & security:** Laravel session authentication, role-based access control (RBAC), CSRF protection, and rate limiting on the public order-tracking endpoint.
* **Data management:** Eloquent soft deletes for orders.
* **Testing & code style:** PHPUnit 12 and Laravel Pint.

---

## 🇪🇸 Instrucciones de Instalación y Configuración

### 1. Prerrequisitos
* PHP 8.3 o superior dentro de la rama 8.x y Composer.
* Node.js 22.12 o superior y npm.
* Extensión `pdo_sqlite` de PHP para la base de datos por defecto, o servidor MySQL junto con `pdo_mysql` si se configura MySQL.

### 2. Clonar el repositorio e instalar dependencias PHP
```powershell
git clone [https://github.com/RobertoDanRam/Kopion_web-app.git](https://github.com/RobertoDanRam/Kopion_web-app.git)
cd Kopion_web-app
composer install
Copy-Item .env.example .env
php artisan key:generate
```
*(En Linux/macOS utiliza `cp .env.example .env` en lugar de `Copy-Item`).*

### 3. Configurar la base de datos local
Con la configuración por defecto (`DB_CONNECTION=sqlite`), crea el archivo de la base de datos y ejecuta las migraciones y *seeders*:
```powershell
if (-not (Test-Path database/database.sqlite)) {
    New-Item -ItemType File database/database.sqlite
}
php artisan migrate --seed
```
*(En Linux/macOS puedes crear el archivo con `touch database/database.sqlite`).*

Los *seeders* crean los roles y sucursales iniciales. En entorno local (`APP_ENV=local`), también generan usuarios y órdenes de prueba sobre una base de datos limpia.

*(Opcional — MySQL):* Si deseas usar MySQL en lugar de SQLite, actualiza `DB_CONNECTION=mysql` y tus credenciales locales en `.env` antes de correr `php artisan migrate --seed`. Nunca subas el archivo `.env` ni credenciales reales al repositorio.

### 4. Compilar el frontend y ejecutar Laravel
```powershell
npm ci --legacy-peer-deps
npm run build
php artisan serve
```
> **Nota:** Se utiliza `--legacy-peer-deps` porque el proyecto fija Vite 8 junto con `@vitejs/plugin-vue` 5 (cuyo rango declarado de *peer dependencies* contempla Vite 5 y 6).

Abre la aplicación en **`http://localhost:8000`**:
* **Rastreo público de clientes:** `http://localhost:8000/` o `http://localhost:8000/track`
* **Inicio de sesión de empleados:** `http://localhost:8000/login`

## 🇬🇧 Installation & Setup Instructions

### 1. Prerequisites
* PHP 8.3 or later in the 8.x series and Composer.
* Node.js 22.12 or later and npm.
* The `pdo_sqlite` PHP extension for the default database, or MySQL and `pdo_mysql` if using MySQL.

### 2. Clone and install PHP dependencies
```powershell
git clone [https://github.com/RobertoDanRam/Kopion_web-app.git](https://github.com/RobertoDanRam/Kopion_web-app.git)
cd Kopion_web-app
composer install
Copy-Item .env.example .env
php artisan key:generate
```
*(On Linux/macOS, use `cp .env.example .env` instead of `Copy-Item`).*

### 3. Set up the local database
With the default `DB_CONNECTION=sqlite`, create the database file and run the migrations and seeders:
```powershell
if (-not (Test-Path database/database.sqlite)) {
    New-Item -ItemType File database/database.sqlite
}
php artisan migrate --seed
```
*(On Linux/macOS, you can create the file with `touch database/database.sqlite`).*

The seeders create roles and branches. In the local environment (`APP_ENV=local`), they also create sample users and orders on a fresh database.

*(Optional — MySQL):* To use MySQL instead of SQLite, update `DB_CONNECTION=mysql` and your local credentials in `.env` before running `php artisan migrate --seed`. Never commit `.env` or real production credentials to the repository.

### 4. Build the frontend and start Laravel
```powershell
npm ci --legacy-peer-deps
npm run build
php artisan serve
```
> **Note:** `--legacy-peer-deps` is used because the repository pins Vite 8 alongside `@vitejs/plugin-vue` 5 (whose declared peer dependency range targets Vite 5 and 6).

Open **`http://localhost:8000`**:
* **Public Customer Tracking:** `http://localhost:8000/` or `http://localhost:8000/track`
* **Employee Login:** `http://localhost:8000/login`

---

## 🇪🇸 Configuración del Administrador

Por seguridad, este repositorio no incluye contraseñas reales de producción, tokens ni secretos.

* **Entorno local (Seeders):** Ejecutar `php artisan migrate --seed` en `APP_ENV=local` ejecuta los *seeders* ubicados en `database/seeders/`, generando los roles, sucursales y cuentas de prueba locales (incluyendo una cuenta con rol **Admin**).
* **Creación manual vía Artisan Tinker:** Puedes crear un usuario Administrador en cualquier momento ejecutando:
```powershell
php artisan tinker
```
Dentro de Tinker, crea el usuario asignándolo al rol `Admin` y encriptando su contraseña con `Hash::make(...)` usando tus credenciales locales.

## 🇬🇧 Default Administrator Setup

For security reasons, no real production passwords, tokens, or secrets are committed to this repository.

* **Local Environment (Seeders):** Running `php artisan migrate --seed` under `APP_ENV=local` executes the seeders in `database/seeders/`, populating roles, branches, and local test accounts (including an **Admin** account).
* **Manual Creation via Artisan Tinker:** You can create an Administrator user at any time by running:
```powershell
php artisan tinker
```
Inside Tinker, create the user assigned to the `Admin` role with a hashed password (`Hash::make(...)`) using your desired local credentials.

---

## 🇪🇸 Roles de Usuario y Permisos (RBAC)

* **Admin (Dirección / Administración):** Acceso completo al panel administrativo, gestión de usuarios y roles, creación y edición de órdenes, borrado lógico (*Soft Deletes*), restauración de órdenes archivadas y autorización de cualquier transición del ciclo de vida.
* **Editor (Inventario y Producción):** Gestiona la preparación de pedidos en el tablero de ciclo de vida (*Order Lifecycle Board*). Puede avanzar órdenes de **Ordered → In process → In route** y reportar faltantes de insumos. No puede crear órdenes, eliminarlas ni confirmar la entrega final.
* **Collaborator (Ventas de Mostrador y Entrega):** Registra nuevas órdenes (asignadas automáticamente a **Ordered**) y confirma la entrega final al cliente (**In route → Delivered**). No puede modificar etapas de producción/almacén ni administrar usuarios.
* **Cliente Público (Sin inicio de sesión):** Consulta el estado de su orden en tiempo real desde la pantalla pública ingresando su **Customer Number** e **Invoice Number**, resguardando datos personales conforme a la LFPDPPP.

## 🇬🇧 User Roles & Permissions (RBAC)

* **Admin (Management / Administration):** Full access to the administrative dashboard, user and role management, order creation and editing, logical deletion (*Soft Deletes*), restoration of archived orders, and authorization of any lifecycle transition.
* **Editor (Inventory & Production):** Manages order preparation on the Order Lifecycle Board. Can advance orders from **Ordered → In process → In route** and log supply shortages. Cannot create orders, delete orders, or confirm final delivery.
* **Collaborator (Counter Sales & Delivery):** Registers new customer orders (automatically set to **Ordered**) and confirms final handoff to the customer (**In route → Delivered**). Cannot modify warehouse/production stages or manage users.
* **Public Customer (No Login Required):** Consults real-time order status through the public tracking portal using their **Customer Number** and **Invoice Number**, safeguarding personal data under LFPDPPP guidelines.

---

## 🇪🇸 Ciclo de Vida de la Orden

Cada orden sigue un flujo secuencial estricto de 4 etapas controlado por permisos de rol:

1. **Ordered:** Estado inicial asignado automáticamente cuando un **Collaborator** (o **Admin**) registra una nueva orden.
2. **In process:** Actualizado por un **Editor** (o **Admin**) al iniciar la producción o preparación del pedido (impresión, engargolado o armado).
3. **In route:** Actualizado por un **Editor** (o **Admin**) cuando el pedido está terminado y listo para entrega en mostrador o traslado dentro del plantel.
4. **Delivered:** Estado final confirmado por un **Collaborator** (o **Admin**) al realizar la entrega al cliente. Una vez completado, el estatus final **Delivered** y su registro de actualización se reflejan de inmediato en la pantalla pública de rastreo.

## 🇬🇧 Order Lifecycle

Every order follows a strict sequential 4-stage workflow enforced by role-based permissions:

1. **Ordered:** Initial status automatically assigned when a **Collaborator** (or **Admin**) creates a new order.
2. **In process:** Updated by an **Editor** (or **Admin**) once production or preparation begins (printing, binding, or assembling items).
3. **In route:** Updated by an **Editor** (or **Admin**) when the order is completed and ready for counter pickup or dispatched for campus delivery.
4. **Delivered:** Final status confirmed by a **Collaborator** (or **Admin**) upon customer handoff. Once completed, the final **Delivered** status and timestamp are immediately visible on the Public Customer Tracking screen.
