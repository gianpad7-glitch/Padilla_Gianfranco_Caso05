# Evidencias del Caso 05 · Gianfranco Padilla

Completa los resultados y el estado posterior en Laragon. Guarda cada captura con el nombre indicado o adjunta la salida correspondiente.

## 1. Menú y estado inicial
- RF1 · Cuenta diego (Caja) · Commit `7890bad`.
- Pasos: ingresar, buscar CAF-02 y después CAF-01.
- Esperado: solo el producto activo se puede pedir y Diego inicia con cero pedidos.
- Real: [completar]
- Estado posterior: [completar]. [Captura del menú](evidencias/01_menu.png).
- Validación: Cafeteria::menu filtra por activo y código mediante parámetros.

## 2. Registro y resumen
- RF2 y RF3 · Cuenta diego (Caja) · Commit `7890bad`.
- Pasos: escribir 3 en CAF-01 y pulsar Registrar pedido.
- Esperado: 3 × S/ 6.50 = S/ 19.50, estado Pendiente.
- Real: [completar]
- Estado posterior: [completar]. [Captura del éxito](evidencias/02_exito.png).
- Validación: Cafeteria::registrar consulta el precio del producto activo y calcula en céntimos. Cafeteria::pedidos recupera los importes persistidos.

## 3. Cantidad fuera del rango
- RF2 y RF3, RNF2 · Cuenta diego (Caja) · Commit `7890bad`.
- Pasos: solicitar 11 unidades de CAF-01. Revisar el mensaje y abrir de nuevo la página principal.
- Esperado: rechazo del segundo registro y conservación del primero.
- Real: [completar]
- Estado posterior: [completar]. [Captura del rechazo](evidencias/03_rechazo.png).
- Validación: Cafeteria::registrar comprueba el rango antes de insertar. El esquema agrega una restricción CHECK.

## 4. Preparación
- RF4 · Cuenta cocina y comprobación con diego · Commit `7890bad`.
- Pasos: abrir cocina en otra sesión, pulsar Marcar preparado y actualizar la vista de Diego.
- Esperado: el pedido sale de pendientes y Caja ve Preparado.
- Real: [completar]
- Estado posterior: [completar]. [Cocina](evidencias/04_cocina.png) y [Caja](evidencias/05_final.png).
- Validación: public/index.php verifica el rol Cocina y Cafeteria::preparar actualiza solo un pedido pendiente.

## Uso de IA
Se utilizó ChatGPT para desarrollar y probar la aplicación. Una sugerencia fue validar el rango desde el servidor. El ajuste consistió en permitir escribir 11 en el formulario para que PHP pudiera recibir el intento y mostrar el rechazo junto al resumen. La prueba en el navegador confirmó que el pedido original se conservó.
