# Caso 05 · Pedidos de una cafetería
Gianfranco Padilla · Taller de Programación Web

## Instalación en Laragon
Extraer en D:\laragon\www. Abrir la terminal de Laragon después de pulsar Start All.
Se necesita PHP 8.1 o superior, PDO MySQL, Composer 2 y MySQL o MariaDB.

    cd /d D:\laragon\www\Padilla_Gianfranco_Caso05
    composer install
    mysql --default-character-set=utf8mb4 -u root

Si root tiene contraseña, añadir -p. Dentro de MySQL, en una instalación limpia, ejecutar una vez:

    SOURCE sql/01_instalar.sql;
    SELECT DATABASE();
    SELECT COUNT(*) FROM pedidos;
    EXIT;

La base caso05_cafeteria_gianfranco empieza con cero pedidos. El servidor web usa el puerto 8055. Para cambiar las credenciales o el puerto de MySQL, copiar config/ejemplo.php como config/local.php y editar la copia. La configuración de ejemplo usa root sin contraseña en 3306.

    php -S 127.0.0.1:8055 -t public

Abrir http://127.0.0.1:8055 y dejar abierta la terminal. La clave ficticia de diego y cocina es Cafe05! (incluye el signo final).

## Demostración
Con diego buscar CAF-01 y registrar 3 unidades. El resumen se abre en Mis pedidos. Intentar 11 unidades antes de preparar el pedido. Con cocina en incógnito marcar el pedido como preparado. Actualizar la vista de Diego. Consulta las pruebas de Gianfranco en evidencias.md y las capturas en evidencias/.

## Implementación
El controlador public/index.php valida sesión, rol y token. Caja consulta sus propios pedidos. Cocina trabaja con los pendientes. En src/Cafeteria.php se valida la cantidad, se comprueba el estado activo y se toma el precio de MySQL. Se guarda el código, el precio unitario y el total del momento de la compra. El cambio de estado exige que el pedido siga pendiente.
