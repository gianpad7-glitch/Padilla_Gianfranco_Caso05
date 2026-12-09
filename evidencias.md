# Evidencias del Caso 05 · Gianfranco Padilla

Realicé las pruebas en mi laptop con Laragon desde `D:\laragon\www\Padilla_Gianfranco_Caso05`. Usé la base `caso05_cafeteria_gianfranco` y abrí la aplicación en `http://127.0.0.1:8055`. Las capturas corresponden a esa ejecución.

## 1. Menú y estado inicial
- RF1 · Cuenta diego (Caja) · Commit `7890bad`.
- Pasos: inicié sesión como Diego y busqué CAF-01.
- Esperado: CAF-01 aparece en el menú activo y Diego inicia con cero pedidos.
- Real: Vi CAF-01 (Sándwich) a S/ 6.50 y «Mis pedidos (0)».
- Estado posterior: Cero pedidos de Diego. [Captura del menú](evidencias/01_menu.webp).
- Validación: Cafeteria::menu filtra por activo y código mediante parámetros.

## 2. Registro y resumen
- RF2 y RF3 · Cuenta diego (Caja) · Commit `7890bad`.
- Pasos: escribir 3 en CAF-01 y pulsar Registrar pedido.
- Esperado: 3 × S/ 6.50 = S/ 19.50, estado Pendiente.
- Real: La aplicación confirmó el registro del pedido #1 y mostró 3 unidades a S/ 6.50, con total S/ 19.50.
- Estado posterior: Un pedido pendiente. [Captura del éxito](evidencias/02_exito.webp).
- Validación: Cafeteria::registrar consulta el precio del producto activo y calcula en céntimos. Cafeteria::pedidos recupera los importes persistidos.

## 3. Cantidad fuera del rango
- RF2 y RF3, RNF2 · Cuenta diego (Caja) · Commit `7890bad`.
- Pasos: escribí 11 en CAF-01, pulsé Registrar pedido y revisé el aviso y la tabla.
- Esperado: rechazo del segundo registro y conservación del primero.
- Real: Recibí HTTP 422 y el mensaje de que el rango permitido es de 1 a 10 unidades enteras.
- Estado posterior: Se conservó solo el pedido #1, pendiente, con 3 unidades y S/ 19.50. [Captura del rechazo](evidencias/03_rechazo.webp).
- Validación: Cafeteria::registrar comprueba el rango antes de insertar. El esquema agrega una restricción CHECK.

## 4. Preparación
- RF4 · Cuenta cocina y comprobación con diego · Commit `7890bad`.
- Pasos: abrir cocina en otra sesión, pulsar Marcar preparado y actualizar la vista de Diego.
- Esperado: el pedido sale de pendientes y Caja ve Preparado.
- Real: Entré como Rosa (Cocina) en incógnito. La aplicación confirmó que el pedido #1 quedó preparado y mostró cero pendientes. Volví a Caja y vi el estado Preparado.
- Estado posterior: Un pedido preparado, con la misma cantidad y el mismo total. [Cocina](evidencias/04_cocina.webp) y [Caja](evidencias/05_final.webp).
- Validación: public/index.php verifica el rol Cocina y Cafeteria::preparar actualiza solo un pedido pendiente.

## Uso de IA
Usé IA como apoyo para desarrollar y comprender la aplicación y redactar la documentación. 
Una sugerencia de la IA fue validar en PHP que la cantidad estuviera entre 1 y 10. El formulario se dejó abierto a valores fuera de ese rango para comprobar el rechazo del servidor. Yo mismo ingresé 11 unidades y confirmé que el sistema rechazó el intento y conservó el pedido original de 3 unidades por S/ 19.50.
