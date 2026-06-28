# Práctica 7 — Web App con Dockerfile y Docker Compose

Aplicación web "Hola Mundo" desarrollada en **PHP + Apache** que se conecta a una base de datos **MySQL** mediante **Docker Compose**. Cada vez que se abre la página, la aplicación registra una visita en la base de datos y muestra el total acumulado, demostrando de forma visible que la conexión funciona.

## Objetivo de la práctica

Crear una aplicación web sencilla que se conecte a una base de datos MySQL usando Docker Compose, levantando dos servicios (servidor de aplicación y base de datos) con un solo comando.

## Tecnologías usadas

- **PHP 8.2** (con la extensión PDO MySQL)
- **Apache** (incluido en la imagen `php:8.2-apache`)
- **MySQL 8.0**
- **Docker** y **Docker Compose**

## Estructura del proyecto

```
practica7-webapp-docker/
├── src/
│   └── index.php          # Aplicación web "Hola Mundo" + conexión a MySQL
├── Dockerfile             # Imagen del servicio de aplicación (PHP + Apache)
├── docker-compose.yml     # Definición de los servicios (app y base de datos)
├── .gitignore
└── README.md
```

## Requisitos previos

- [Docker](https://www.docker.com/) instalado.
- [Docker Compose](https://docs.docker.com/compose/) (incluido en Docker Desktop).

## Cómo ejecutar el proyecto

Desde la carpeta raíz del proyecto, ejecuta:

```bash
docker compose up --build -d
```

Esto construye la imagen de la aplicación, levanta MySQL y, una vez que la base de datos está lista (gracias al *healthcheck*), arranca el servidor web.

## URL para probar la aplicación

Abre el navegador en:

```
http://localhost:8080
```

Recarga la página varias veces: el contador de visitas debe aumentar, confirmando que la app está leyendo y escribiendo en MySQL.

## Comandos principales

| Acción | Comando |
|--------|---------|
| Levantar el proyecto | `docker compose up --build -d` |
| Ver el estado de los servicios | `docker compose ps` |
| Ver los logs | `docker compose logs -f` |
| Detener los contenedores | `docker compose down` |
| Reiniciar desde cero (borra la base de datos) | `docker compose down -v` |

## Explicación de los servicios de Docker Compose

- **app**: servidor de aplicación PHP + Apache construido a partir del `Dockerfile`. Sirve `index.php` y se conecta a MySQL usando variables de entorno. Publicado en el puerto `8080` del host.
- **db**: base de datos MySQL 8.0. Guarda los datos en el volumen `db_data` para que persistan entre reinicios e incluye un *healthcheck* para que la app solo arranque cuando MySQL esté lista.

## Evidencia esperada de funcionamiento

Al abrir `http://localhost:8080` deberías ver:

- El mensaje **"Hola Mundo desde Docker"**.
- Un mensaje confirmando que **la conexión a MySQL fue exitosa**.
- El **total de visitas registradas**, que aumenta cada vez que recargas la página.

![Aplicación funcionando: Hola Mundo desde Docker conectado a MySQL](img/prueba.png)

## Cómo detener los contenedores

```bash
docker compose down
```

Esto detiene y elimina los contenedores, pero **conserva** los datos de la base de datos en el volumen.

## Cómo reiniciar desde cero (borrar la base de datos)

```bash
docker compose down -v
```

La opción `-v` elimina también el volumen `db_data`, por lo que el contador de visitas vuelve a empezar desde cero la próxima vez que levantes el proyecto.

## Cumplimiento de los requisitos de la práctica

| Requisito | Estado |
|-----------|:------:|
| a) Carpeta `src` con el código de la app | ✅ |
| b) Archivo `docker-compose.yml` con los servicios | ✅ |
| c) Servicio de servidor de aplicación (PHP + Apache) | ✅ |
| d) Servicio de base de datos MySQL | ✅ |
| App conectada a MySQL y demostrando la conexión | ✅ |
| Proyecto listo para subir a GitHub | ✅ |

## Autor

**Michael Sanchez, 2024-0063**
