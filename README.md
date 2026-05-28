# Sitio Web Personal - Danny Romero

## Descripcion

Sitio web personal desarrollado con HTML, CSS, Bootstrap, JavaScript, PHP y MySQL.

El proyecto incluye una pagina de perfil personal, un formulario de contacto funcional, validacion de datos, CAPTCHA y una zona privada para revisar los mensajes recibidos.

## Uso

1. Abrir la pagina principal del sitio.
2. Revisar la informacion personal en el perfil.
3. Ir a la seccion de contacto.
4. Completar el formulario con nombre, correo, mensaje y codigo de seguridad.
5. Enviar el mensaje.
6. El mensaje se guarda en la base de datos y se muestra una confirmacion.

## Zona Privada

Permite revisar los mensajes enviados desde el formulario de contacto.

Credenciales de prueba:

```text
Usuario: admin
Contrasena: admin123
```

## Base de Datos

El archivo SQL se encuentra en:

```text
database/schema.sql
```

## Estructura de Carpetas

```text
catalogo_personal/
├── actions/
│   ├── captcha.php
│   ├── logout_admin.php
│   ├── procesar_admin.php
│   └── procesar_contacto.php
├── config/
│   └── db.php
├── database/
│   └── schema.sql
├── partials/
│   ├── footer.php
│   └── header.php
├── public/
│   ├── css/
│   │   ├── contacto.css
│   │   ├── mensajes.css
│   │   ├── perfil.css
│   │   └── style.css
│   ├── img/
│   │   └── perfil.jpeg
│   └── js/
│       └── contacto.js
├── views/
│   ├── contacto.php
│   ├── login_admin.php
│   ├── mensajes.php
│   └── perfil.php
├── index.php
└── README.md
```

## Enlace del Hosting

```text
https://dannyromero.atwebpages.com/
```
