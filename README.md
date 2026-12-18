# Pasificode Soporte

Aplicación web para gestionar el soporte técnico de una empresa de mantenimiento de computadores, impresoras, biométricos y redes.

## Qué hace
- Registra clientes y sus equipos.
- Crea solicitudes de soporte con estado (Pendiente, En proceso, Terminada) y solución aplicada.
- Guarda el historial de cada equipo.
- Genera un reporte mensual por estado y tipo de equipo.

## Tecnologías
PHP, MySQL (MariaDB), HTML y CSS. Se ejecuta con XAMPP.

## Cómo probarlo
1. Instala XAMPP y enciende Apache y MySQL.
2. Copia esta carpeta en `C:\xampp\htdocs\soporte`.
3. En phpMyAdmin, importa `base_datos.sql`.
4. Abre `http://localhost/soporte`.

## Seguridad
Usa consultas preparadas contra inyección SQL y escapa el texto que se muestra en pantalla.

## Pendiente
Inicio de sesión, contraseña para la base de datos y edición o eliminación de clientes.

Hecho por Andrés Felipe Mosquera Murillo.
