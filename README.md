# Validador de códigos de equipos


## Tecnologías

| Capa | Tecnología |
| --- | --- |
| Backend | PHP 8.5, Laravel 13 |
| Base de datos | PostgreSQL 17 |
| Frontend | Vue 3, Vite 8, PrimeVue 4, PrimeIcons |
| Contenedores | Docker, Docker Compose |

## Depliegue en producción

- **Frontend**: https://leasein-parte-1.vercel.app
- **Backend**: https://leasein-parte-1-production.up.railway.app

## Ejecución local con Docker

### 1. Requisitos

- [Docker Desktop](https://www.docker.com/products/docker-desktop/) (o Docker Engine + plugin Compose) en ejecución.

- Los puertos **8081**, **8001** y **5433** libres en tu máquina

No hace falta tener PHP, Composer, Node ni PostgreSQL instalados: todo se construye dentro de los contenedores.

### 2. Clonar el repositorio

```bash
git clone <url-del-repositorio>
cd <carpeta-del-repositorio>
```

### 3. Construir y levantar los servicios

Desde la raíz del repositorio (donde está `docker-compose.yml`):

```bash
docker compose up --build -d
```

Se levantan tres contenedores:

| Servicio | Qué hace | URL en tu máquina |
| --- | --- | --- |
| `db` | PostgreSQL 17 (base `leasein`, usuario `leasein`, contraseña `leasein`) | `localhost:5433` |
| `backend` | API Laravel | http://localhost:8001/api |
| `frontend` | Aplicación Vue compilada, servida por nginx | http://localhost:8081 |

El backend espera a que PostgreSQL esté listo (healthcheck). Al arrancar ejecuta automáticamente las migraciones y el seeder, que carga 30 equipos de ejemplo.

### 4. Comprobar que todo funciona

Abre **http://localhost:8081** en el navegador:
   - Escribe `EQ` en el filtro de la columna Código: aparecen `EQ001`, `EQ-A12`, `NB-EQ-15`, etc.
   - Pega en el textarea, uno por línea, `EQ001`, `A12` y `EQ999`, y pulsa **"Filtrar por códigos pegados"**. La tabla muestra `EQ001` y `EQ-A12`, y la alerta lista `A12` y `EQ999` como no encontrados. `A12` aparece en la tabla por subcadena, pero no existe como código exacto.
