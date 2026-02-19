# 🐳 GUÍA DOCKER - ARRANQUE RÁPIDO

## ⚡ INICIO RÁPIDO (Opción 1 - Automático)

```bash
cd /ruta/del/proyecto
chmod +x start-docker.sh
./start-docker.sh
```

Listo! Accede a: **http://localhost:8000**

---

## 🔧 INICIO MANUAL (Opción 2)

### 1. Detener containers anteriores (si existen)
```bash
sudo docker compose down
```

### 2. Iniciar Docker
```bash
sudo docker compose up -d
```

### 3. Ver que todo inició correctamente
```bash
sudo docker compose logs --tail=20
```

Deberías ver algo como:
```
✅ SERVIDOR LISTO EN: http://localhost:8000
✅ VITE DEV SERVER EN: http://localhost:5173
```

---

## 🌐 ACCESO A LA APLICACIÓN

- **WEB**: http://localhost:8000
- **VITE DEV**: http://localhost:5173 (solo si necesitas assets en tiempo real)

---

## 📊 MONITOREAR DOCKER

### Ver logs en tiempo real
```bash
sudo docker compose logs -f
```

### Ver recursos que consume
```bash
sudo docker stats
```

### Ver containers activos
```bash
sudo docker ps
```

---

## ⚙️ COMANDOS ÚTILES

### Entrar al contenedor
```bash
sudo docker compose exec app bash
```

### Ejecutar artisan dentro del contenedor
```bash
sudo docker compose exec app php artisan migrate
sudo docker compose exec app php artisan cache:clear
```

### Ver logs de un servicio específico
```bash
sudo docker compose logs app
sudo docker compose logs node
```

### Reiniciar solo el contenedor de app
```bash
sudo docker compose restart app
```

---

## 🚫 PROBLEMAS COMUNES

### "Cannot find the page"
**Solución:**
```bash
# Detener
sudo docker compose down

# Iniciar de nuevo
sudo docker compose up -d

# Esperar 10 segundos
sleep 10

# Ver logs
sudo docker compose logs app
```

### Docker consume muchos recursos
**Ya viene optimizado en docker-compose.yml:**
- **App**: Máx 2 CPUs, 1GB RAM
- **Node**: Máx 1 CPU, 512MB RAM

Si aún consume mucho:
```bash
# Detener todo
sudo docker compose down

# Prune
sudo docker system prune -f --volumes

# Iniciar limpio
sudo docker compose up -d
```

### "Port 8000 is already in use"
```bash
# Encontrar qué usa el puerto
sudo lsof -i :8000

# Matar el proceso
sudo kill -9 <PID>

# O cambiar el puerto en docker-compose.yml:
# "8001:8080" en lugar de "8000:8080"
```

---

## 📝 ESTRUCTURA DOCKER

```
docker-compose.yml          (Configuración principal)
├─ app                      (PHP 8.4 + Apache)
│  ├─ Port: 8000:8080
│  ├─ Database: SQLite local
│  └─ Storage: local (no cloud)
│
└─ node                     (Node 20 Alpine)
   ├─ Port: 5173
   └─ Vite dev server
```

---

## 🔐 INFORMACIÓN IMPORTANTE

1. **Docker NO modifica tu código** - Solo ejecuta la app
2. **Base de datos en SQLite** - Archivo local, no requiere servidor
3. **Storage en /storage** - Imágenes se guardan localmente
4. **Limites de recursos** - Ya configurados para no saturar tu PC

---

## ✅ CHECKLIST INICIAL

- [ ] Ejecuté `./start-docker.sh` o `sudo docker compose up -d`
- [ ] Veo en logs: "SERVIDOR LISTO EN: http://localhost:8000"
- [ ] Acceso a http://localhost:8000 funciona
- [ ] `sudo docker stats` muestra menos del 50% CPU
- [ ] La app carga en menos de 3 segundos

Si todo ✅, ¡docker está configurado correctamente!

---

**Última actualización:** 2026-02-18
