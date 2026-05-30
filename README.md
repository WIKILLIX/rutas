# Ruta — Calculadora de Rutas Intermunicipales

Aplicación Laravel + Vue 3 para calcular rutas entre ciudades de Colombia usando la Google Maps Directions API. Cada ruta se divide en tramos y se guarda en base de datos para consultas posteriores sin consumir la API nuevamente.

## Requisitos

- PHP 8.3+
- Node.js 20+
- Composer
- PostgreSQL

## Instalación

```bash
composer install
npm install
cp .env.example .env
php artisan key:generate
php artisan migrate
```

## Configurar API Key de Google Maps

Esta aplicación usa la **Google Maps Directions API** para calcular rutas. Necesitas una clave de API con el servicio **Directions API** habilitado.

1. Ve a [Google Cloud Console](https://console.cloud.google.com/)
2. Crea un proyecto o selecciona uno existente
3. Habilita la **Directions API**
4. Genera una clave de API
5. Agrégala en tu archivo `.env`:

```
GOOGLE_MAPS_API_KEY=tu_clave_aqui
```

## Ejecutar

```bash
php artisan serve
npm run dev
```

O en producción:

```bash
npm run build
```

## Uso

- Ingresa ciudad de **origen** y **destino**
- Opcionalmente agrega **ciudades intermedias** para dividir la ruta en múltiples tramos
- Presiona **Calcular ruta** para obtener la ruta desde Google Maps
- Usa el botón **Historial** para ver rutas previamente consultadas sin volver a llamar a la API
