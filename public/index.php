<?php
declare(strict_types=1);
use Cafe\Cafeteria;

require dirname(__DIR__) . '/vendor/autoload.php';
session_name('cafeteria05');
session_start(['cookie_httponly' => true, 'cookie_samesite' => 'Lax']);
header('Cache-Control: no-store');
header('Content-Type: text/html; charset=UTF-8');

function dato(array $campos, string $nombre): string
{
    return is_string($campos[$nombre] ?? null) ? trim($campos[$nombre]) : '';
}

function h(mixed $texto): string
{
    return htmlspecialchars((string) $texto, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}

function volver(string $mensaje = ''): never
{
    $_SESSION['aviso'] = $mensaje;
    header('Location: index.php', true, 303);
    exit;
}

$usuario = $_SESSION['usuario'] ?? null;
$token = $_SESSION['token'] ??= bin2hex(random_bytes(32));
$aviso = $_SESSION['aviso'] ?? '';
unset($_SESSION['aviso']);
$error = '';
$codigo = strtoupper(dato($_GET, 'codigo'));
$cantidad = dato($_POST, 'cantidad');
$base = dirname(__DIR__) . '/config/';
try {
    $config = require $base . (is_file($base . 'local.php') ? 'local.php' : 'ejemplo.php');
    $db = new PDO($config['dsn'], $config['usuario'], $config['clave'], [
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
        PDO::ATTR_EMULATE_PREPARES => false,
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION
    ]);
    $cafe = new Cafeteria($db);
    try {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            if (!hash_equals($token, dato($_POST, 'token'))) {
                throw new DomainException('Vuelve a abrir el formulario.', 403);
            }
            $accion = dato($_POST, 'accion');
            if ($accion === 'ingresar' && !$usuario) {
                $clave = is_string($_POST['clave'] ?? null) ? $_POST['clave'] : '';
                $cuenta = $cafe->ingresar(dato($_POST, 'usuario'), $clave);
                session_regenerate_id(true);
                $_SESSION = ['usuario' => $cuenta];
                volver();
            }
            if ($accion === 'salir') {
                $_SESSION = [];
                session_regenerate_id(true);
                volver();
            }
            if ($accion === 'registrar' && ($usuario['rol'] ?? '') === 'Caja') {
                $codigo = strtoupper(dato($_POST, 'codigo'));
                $id = $cafe->registrar((int) $usuario['id'], $codigo, $cantidad);
                volver("Pedido #$id registrado. Resumen guardado en Mis pedidos.");
            }
            if ($accion === 'preparar' && ($usuario['rol'] ?? '') === 'Cocina') {
                $id = filter_var(dato($_POST, 'id'), FILTER_VALIDATE_INT, ['options' => ['min_range' => 1]]);
                if (!$id) {
                    throw new DomainException('Pedido inválido.', 422);
                }
                $cafe->preparar($id);
                volver("Pedido #$id marcado como Preparado.");
            }
            throw new DomainException('Tu cuenta carece de permiso para esta operación.', 403);
        }
    } catch (DomainException $e) {
        http_response_code($e->getCode());
        $error = $e->getMessage();
    }
    $caja = ($usuario['rol'] ?? '') === 'Caja';
    $menu = $caja ? $cafe->menu($codigo) : [];
    $pedidos = $usuario ? $cafe->pedidos($usuario) : [];
} catch (Throwable $e) {
    error_log((string) $e);
    http_response_code(500);
    exit('Revisa la conexión a MySQL y la instalación de las tablas.');
}
require dirname(__DIR__) . '/vistas/panel.php';
