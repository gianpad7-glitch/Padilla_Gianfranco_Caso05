<!doctype html>
<html lang="es">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>Cafetería · Pedidos</title>
<link rel="stylesheet" href="estilo.css">
</head>
<body>
<header><div class="fila">
<strong>Café del Patio</strong>
<?php if ($usuario): ?>
<span><?= h($usuario['nombre']) ?> · <?= h($usuario['rol']) ?></span>
<form method="post" action="index.php">
<input type="hidden" name="token" value="<?= h($token) ?>">
<button name="accion" value="salir">Cerrar sesión</button>
</form>
<?php endif; ?>
</div></header>
<main>
<?php if ($error): ?><p role="alert">HTTP <?= http_response_code() ?> · <?= h($error) ?></p><?php endif; ?>
<?php if ($aviso): ?><p role="status"><?= h($aviso) ?></p><?php endif; ?>
<?php if (!$usuario): ?>
<section class="login">
<h1>Iniciar sesión</h1>
<form method="post">
<input type="hidden" name="token" value="<?= h($token) ?>">
<label>Usuario<input name="usuario" autocomplete="username" required></label>
<label>Contraseña<input name="clave" type="password" autocomplete="current-password" required></label>
<button name="accion" value="ingresar">Ingresar</button>
</form>
</section>
<?php else: ?>
<?php if ($caja): ?>
<section>
<h1>Menú activo</h1>
<form class="fila" method="get">
<label>Código<input name="codigo" value="<?= h($codigo) ?>" placeholder="CAF-01" maxlength="16"></label>
<button>Buscar</button><a href="index.php">Ver todos</a>
</form>
<?php if (!$menu): ?><p>Sin productos activos para ese código.</p><?php endif; ?>
<?php foreach ($menu as $item): ?>
<form method="post" action="index.php" class="fila producto">
<input type="hidden" name="token" value="<?= h($token) ?>">
<input type="hidden" name="codigo" value="<?= h($item['codigo']) ?>">
<strong><?= h($item['codigo']) ?> · <?= h($item['nombre']) ?> · S/ <?= h($item['precio']) ?></strong>
<label>Cantidad (1 a 10)<input name="cantidad" inputmode="numeric" value="<?= h($cantidad) ?>" required></label>
<button name="accion" value="registrar">Registrar pedido</button>
</form>
<?php endforeach; ?>
</section>
<?php endif; ?>
<section>
<h2><?= $caja ? 'Mis pedidos' : 'Pedidos pendientes' ?> (<?= count($pedidos) ?>)</h2>
<?php if (!$pedidos): ?><p><?= $caja ? 'Aún no registraste pedidos.' : 'Sin pedidos pendientes.' ?></p><?php else: ?>
<div class="tabla"><table>
<thead><tr><th>Pedido</th><th>Producto</th><th>Cajero</th><th>Cantidad</th><th>Precio unitario</th><th>Total</th><th>Estado</th>
<?php if (!$caja): ?><th>Acción</th><?php endif; ?></tr></thead>
<tbody>
<?php foreach ($pedidos as $p): ?>
<tr>
<td>#<?= h($p['id']) ?></td><td><?= h($p['codigo']) ?> · <?= h($p['producto']) ?></td>
<td><?= h($p['cajero']) ?></td><td><?= h($p['cantidad']) ?></td>
<td>S/ <?= h($p['precio_unitario']) ?></td><td><b>S/ <?= h($p['total']) ?></b></td>
<td><span class="estado <?= h($p['estado']) ?>"><?= h($p['estado']) ?></span></td>
<?php if (!$caja): ?>
<td><form method="post" action="index.php">
<input type="hidden" name="token" value="<?= h($token) ?>">
<input type="hidden" name="id" value="<?= h($p['id']) ?>">
<button name="accion" value="preparar">Marcar preparado</button>
</form></td>
<?php endif; ?>
</tr>
<?php endforeach; ?>
</tbody></table></div>
<?php endif; ?>
</section>
<?php endif; ?>
</main></body></html>
