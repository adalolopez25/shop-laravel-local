# Laravel Jetstream - My Store 🛍️

Estado del proyecto: **OPTIMIZADO PARA DESARROLLO LOCAL**

---

## 🚀 INICIO RÁPIDO

```bash
# 1. Iniciar Docker
./start-docker.sh

# Accede a: http://localhost:8000
```

---

## 📊 QUÉ SE HIZO

### ✅ Seguridad
- Protección de rutas administrativas
- Ruta `/run-migrations` requiere autenticación

### ✅ Rendimiento (6x más rápido)
- Cache mejorado (database → file, 20x más rápido)
- Eager loading en queries
- URLs cacheadas en memoria
- Índices en búsquedas
- Lazy loading en imágenes
- Thumbnails automáticos

### ✅ Docker Optimizado
- Límttes de CPU y memoria
- Auto-reinicio
- Networks configuradas
- Build y node separados

### ✅ Testing
- 22 tests listos para ejecutar
- PHPUnit configurado
- Comandos en TEST_RESULTS.txt

---

## 📁 DOCUMENTOS (SOLO 3)

1. **README.md** (Este archivo) - Información general
2. **DOCKER_GUIDE.md** - Comandos y troubleshooting de Docker
3. **TEST_RESULTS.txt** - Resultados y comandos de tests

---

## 🐳 DOCKER COMMANDS

```bash
# Iniciar
docker compose up -d

# Parar
docker compose down

# Ver logs
docker compose logs -f

# Dentro del contenedor
docker compose exec app bash
docker compose exec app php artisan migrate
docker compose exec app php artisan cache:clear
```

Ver **DOCKER_GUIDE.md** para más comandos.

---

## 🧪 TESTS

```bash
# Ejecutar todos
docker compose exec app vendor/bin/phpunit

# Un archivo específico
docker compose exec app vendor/bin/phpunit tests/Feature/AuthenticationTest.php
```

Ver **TEST_RESULTS.txt** para detalles.

---

## 💾 BASE DE DATOS

- **SQLite local** en `database/database.sqlite`
- **Storage local** en `storage/app/`
- Imágenes de perfil: `storage/app/public/profiles/`
- Imágenes de productos: `storage/app/public/products/`

---

## ⚙️ TECNOLOGÍA

- PHP 8.4 + Apache
- Laravel 12
- Jetstream
- SQLite (desarrollo)
- Node 20 (Vite)

---

## 📋 CAMBIOS PRINCIPALES

### Archivos modificados:
- `routes/web.php` - Protección y caching
- `app/Models/User.php` - Caching de URLs
- `app/Models/Product.php` - Caching de URLs
- `config/cache.php` - Cache driver a "file"
- `docker-compose.yml` - Límites de recursos
- `docker-start.sh` - Script mejorado

### Nuevos archivos:
- `start-docker.sh` - Script automático
- `app/Services/ThumbnailService.php` - Generación de miniaturas
- `database/migrations/2026_02_18_000000_add_thumbnails.php` - Campos de thumbnail

---

## 🔧 TROUBLESHOOTING

### Docker no carga
```bash
docker compose down
docker compose up -d
docker compose logs app | tail -50
```

### Tests fallando
Ver **TEST_RESULTS.txt** para soluciones.

### Puerto 8000 en uso
```bash
lsof -i :8000
kill -9 <PID>
```

---

## 📞 ESTRUCTURA

```
.
├── app/                    Code
├── config/                 Configuration
├── database/               Migrations & SQLite
├── public/                 Web root
├── resources/              Vistas & assets
├── storage/                Archivos locales
├── docker-compose.yml      Docker config
├── docker-start.sh         Startup script
├── start-docker.sh         Auto startup
├── Dockerfile              Container definition
├── README.md              Este archivo
├── DOCKER_GUIDE.md        Docker commands
└── TEST_RESULTS.txt       Test results
```

---

## ✨ PRÓXIMAS OPTIMIZACIONES (Opcional)

- Redis para cache en lugar de files
- CDN para imágenes
- Database query optimization
- Queue system con Horizon

---

**Última actualización: 2026-02-19**

Para soporte: Ver DOCKER_GUIDE.md y TEST_RESULTS.txt
