# API Gestión de Sucursales y Empleados

Este proyecto es una API RESTful desarrollada en **Laravel** para gestionar sucursales y empleados, mostrando el clima actual de cada sucursal mediante integración con una API externa.

---

## 🏗️ Arquitectura

El proyecto sigue principios de **Clean Architecture**:

- **Controllers:** Reciben las peticiones HTTP y delegan la lógica.
- **Services:** Contienen la lógica de negocio y orquestan el flujo.
- **Repositories:** Encapsulan el acceso a datos (Eloquent).
- **Integrations:** Encapsulan la lógica de integración con APIs externas (clima).
- **Resources:** Formatean la salida de los modelos para la API.

---

## 🚀 Funcionalidades

- CRUD de sucursales
- CRUD de empleados
- Relación sucursal-empleados (una sucursal tiene muchos empleados)
- Consulta de clima actual para cada sucursal (temperatura y viento) guardado en cache
- Búsqueda de sucursales por nombre o ciudad

---

## ⚡ Instalación y uso rápido

1. **Clona el repositorio**
   ```bash
   git clone https://github.com/Gastonnter/api-solutiah.git
   cd api-solutiah
   ```

2. **Instala dependencias**
   ```bash
   composer install
   ```

3. **Copia el archivo de entorno y configura la base de datos**
   ```bash
   cp .env.example .env
   # Edita el archivo .env y configura DB_DATABASE, DB_USERNAME, DB_PASSWORD según tu entorno
   ```

4. **Genera la clave de la aplicación**
   ```bash
   php artisan key:generate
   ```

5. **Ejecuta migraciones y seeders**
   ```bash
   php artisan migrate --seed
   ```

6. **Levanta el servidor**
   ```bash
   php artisan serve
   ```

7. **La API estará disponible en** `http://127.0.0.1:8000/api`

---

## 📚 Endpoints principales

- `GET /api/sucursales` — Listar sucursales (con clima y empleados)
- `GET /api/sucursales/{id}` — Detalle de sucursal
- `POST /api/sucursales` — Crear sucursal
- `PUT /api/sucursales/{id}` — Actualizar sucursal
- `DELETE /api/sucursales/{id}` — Eliminar sucursal

- `GET /api/empleados` — Listar empleados (con sucursal)
- `POST /api/empleados` — Crear empleado
- `PUT /api/empleados/{id}` — Actualizar empleado
- `DELETE /api/empleados/{id}` — Eliminar empleado

---

## 🧩 Notas

- El clima se obtiene de la API pública [Open Meteo](https://open-meteo.com/).
- El proyecto está organizado para facilitar el mantenimiento y la escalabilidad.
- Los seeders crean datos de ejemplo para probar la API rápidamente.

---
