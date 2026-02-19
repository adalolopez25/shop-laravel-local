#!/bin/bash

# Script para detener Docker correctamente
echo "🛑 Deteniendo Docker..."
sudo docker compose down

# Limpiar containers y volúmenes no usados
echo "🧹 Limpiando recursos..."
sudo docker system prune -f --volumes

# Esperar un poco
sleep 2

# Iniciar de nuevo
echo "🚀 Iniciando Docker..."
sudo docker compose up -d

# Esperar que inicie
sleep 5

# Ver logs
echo "📋 LOGS DEL CONTENEDOR (primeras líneas):"
sudo docker compose logs --tail=20

echo ""
echo "✅ DOCKER INICIADO CORRECTAMENTE"
echo "🌐 Accede a: http://localhost:8000"
echo "⚡ Vite Dev: http://localhost:5173"
echo ""
echo "Ver logs en tiempo real con:"
echo "  sudo docker compose logs -f"
