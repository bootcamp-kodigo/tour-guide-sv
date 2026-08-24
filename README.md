# Guía Turística de El Salvador

Aplicación web desarrollada en Laravel que muestra un catálogo de destinos turísticos de El Salvador. Permite explorar destinos, visualizar información detallada y enviar formularios de contacto.

## Requisitos Previos

- **PHP 8.3 o superior**
- **Composer**

## Instrucciones de Instalación

### 1. Clonar el repositorio

```bash
git clone https://github.com/bootcamp-kodigo/tour-guide-sv.git
cd tour-guide-sv
```

### 2. Instalar dependencias

```bash
composer install
```

### 3. Ejecutar el servidor

```bash
php artisan serve
```

El proyecto estará disponible en: **http://127.0.0.1:8000/destinos**

## Rutas

| Método | Ruta | Descripción |
|--------|------|-------------|
| GET | `/destinos` | Lista de destinos con filtro por categoría |
| GET | `/destino/{id}` | Detalle de un destino y formulario de contacto |
| POST | `/contacto` | Procesar el formulario de contacto |

## Funcionamiento de la Aplicación

### Página Principal - Lista de Destinos

La página principal muestra todos los destinos turísticos disponibles con la opción de filtrar por categoría.

![Página principal - Lista de destinos](docs/images/01-lista-destinos.png)

### Filtro por Categoría

El usuario puede filtrar los destinos seleccionando una categoría específica (Naturaleza, Playa, Cultural, Arqueológico, Aventura).

![Filtro por categoría](docs/images/02-filtro-categoria.png)

### Detalle de un Destino

Al hacer clic en "Ver Detalles", se muestra la información completa del destino seleccionado: descripción, aspectos destacados, horarios, ubicación y contacto.

![Detalle del destino](docs/images/03-detalle-destino.png)

### Formulario de Contacto

En la parte inferior de cada destino, el usuario puede enviar un formulario para solicitar más información.

![Formulario de contacto](docs/images/04-formulario-contacto.png)

### Confirmación de Envío

Después de enviar el formulario exitosamente, se muestra un mensaje de confirmación con la opción de volver a la lista.

![Confirmación de envío](docs/images/05-confirmacion-envio.png)

### Página 404

Si se intenta acceder a un destino que no existe, se muestra una página de error.

![Página 404 - Destino no encontrado](docs/images/06-404-not-found.png)

## Flujo MVC

### 1. Explorar destinos (GET `/destinos`)

```
Navegador → routes/web.php → DestinationController@index → Destination::filter() → Vista index.blade.php
```

- El navegador envía una petición **GET** a `/destinos`.
- `routes/web.php` dirige la petición al método `index` del `DestinationController`.
- El controlador recibe los parámetros de filtro (categoría) desde el request.
- El controlador llama al modelo `Destination::filter()` que lee el archivo `storage/app/data/destinations.json` y filtra los destinos.
- El controlador pasa los datos a la vista `resources/views/destinations/index.blade.php`.
- La vista Blade genera el HTML con las tarjetas de destinos y lo envía al navegador.

### 2. Ver detalle de un destino (GET `/destino/{id}`)

```
Navegador → routes/web.php → DestinationController@show → Destination::find() → Vista show.blade.php
```

- El navegador envía una petición **GET** a `/destino/1` (por ejemplo).
- `routes/web.php` captura el parámetro `{id}` y lo pasa al método `show` del `DestinationController`.
- El controlador llama al modelo `Destination::find($id)` que busca el destino en el archivo JSON.
- Si no lo encuentra, retorna un error 404.
- Si lo encuentra, pasa los datos a la vista `resources/views/destinations/show.blade.php`.
- La vista genera el HTML con la información detallada y el formulario de contacto.

### 3. Enviar formulario de contacto (POST `/contacto`)

```
Formulario → routes/web.php → ContactController@store → Validación → ContactMessage::save() → Redirect con mensaje
```

- El usuario llena el formulario en la página de detalle y hace clic en "Enviar Solicitud".
- El navegador envía una petición **POST** a `/contacto` con los datos del formulario.
- `routes/web.php` dirige la petición al método `store` del `ContactController`.
- El controlador valida los datos recibidos (nombre, email, etc.).
- El controlador llama al modelo `ContactMessage::save()` que agrega el mensaje al archivo `storage/app/data/contacts.json`.
- El controlador redirige de vuelta a la página del destino con un mensaje de éxito en sesión.
- La vista muestra el banner de confirmación con scroll automático.

### Diagrama general

```
┌──────────────┐         ┌──────────────┐         ┌──────────────┐
│   Navegador  │────────▶│   Rutas      │────────▶│  Controlador │
│  (Vistas)    │◀────────│  web.php     │◀────────│   (HTTP)     │
└──────────────┘         └──────────────┘         └──────┬───────┘
                                                         │
                                                         ▼
                                                  ┌──────────────┐
                                                  │   Modelo     │
                                                  │  (Datos)     │
                                                  └──────┬───────┘
                                                         │
                                                         ▼
                                                  ┌──────────────┐
                                                  │  Archivos    │
                                                  │  JSON        │
                                                  └──────────────┘
```

## Estructura del Proyecto

```
tour-guide-sv/
├── app/
│   ├── Http/Controllers/
│   │   ├── DestinationController.php   # Lista y muestra destinos
│   │   └── ContactController.php       # Procesa formulario de contacto
│   └── Models/
│       ├── Destination.php             # Lee destinos desde JSON
│       └── ContactMessage.php          # Guarda mensajes en JSON
├── resources/views/
│   ├── layouts/
│   │   └── app.blade.php              # Layout principal
│   ├── destinations/
│   │   ├── index.blade.php            # Página de listado
│   │   └── show.blade.php             # Página de detalle
│   └── errors/
│       └── 404.blade.php              # Página de error
├── routes/
│   └── web.php                        # Definición de rutas
├── storage/app/data/
│   ├── destinations.json              # Datos de destinos
│   └── contacts.json                  # Mensajes de contacto
└── public/
    ├── css/styles.css                 # Estilos
    └── images/                        # Imágenes de destinos
```

## Notas

- **No requiere base de datos** - Los datos se almacenan en archivos JSON.
- Los destinos se leen desde `storage/app/data/destinations.json`.
- Los mensajes de contacto se guardan en `storage/app/data/contacts.json`.
