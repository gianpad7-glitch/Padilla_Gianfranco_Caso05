<?php
declare(strict_types=1);
namespace Cafe;

use PDO;
use DomainException;
use Throwable;

final class Cafeteria
{
    public function __construct(private PDO $db) {}

    private function consultar(string $sql, array $datos = []): \PDOStatement
    {
        $consulta = $this->db->prepare($sql);
        $consulta->execute($datos);
        return $consulta;
    }

    public function ingresar(string $usuario, string $clave): array
    {
        $fila = $this->consultar('SELECT * FROM usuarios WHERE usuario = ?', [$usuario])->fetch();
        if (!$fila || !password_verify($clave, $fila['clave'])) {
            throw new DomainException('Revisa el usuario y la contraseña.', 401);
        }
        unset($fila['clave']);
        return $fila;
    }

    public function menu(string $codigo): array
    {
        $sql = 'SELECT codigo, nombre, precio FROM productos WHERE activo = 1';
        if ($codigo === '') {
            return $this->consultar($sql . ' ORDER BY codigo')->fetchAll();
        }
        return $this->consultar($sql . ' AND codigo = ?', [$codigo])->fetchAll();
    }

    public function registrar(int $cajero, string $codigo, string $entrada): int
    {
        if (!preg_match('/^(?:[1-9]|10)$/D', $entrada)) {
            throw new DomainException('La cantidad permitida va de 1 a 10 unidades enteras.', 422);
        }
        $cantidad = (int) $entrada;
        $this->db->beginTransaction();
        try {
            $producto = $this->consultar(
                'SELECT id, codigo, precio FROM productos WHERE codigo = ? AND activo = 1 FOR UPDATE',
                [$codigo]
            )->fetch();
            if (!$producto) {
                throw new DomainException('Selecciona un producto activo del menú.', 422);
            }
            // DECIMAL(9,2) llega como texto. Se multiplica en céntimos para conservar la precisión.
            $centimos = (int) str_replace('.', '', $producto['precio']) * $cantidad;
            $total = sprintf('%d.%02d', intdiv($centimos, 100), $centimos % 100);
            $this->consultar(
                'INSERT INTO pedidos (producto_id,cajero_id,codigo,cantidad,precio_unitario,total)
                 VALUES (?,?,?,?,?,?)',
                [$producto['id'], $cajero, $producto['codigo'], $cantidad, $producto['precio'], $total]
            );
            $id = (int) $this->db->lastInsertId();
            $this->db->commit();
            return $id;
        } catch (Throwable $error) {
            if ($this->db->inTransaction()) {
                $this->db->rollBack();
            }
            throw $error;
        }
    }

    public function pedidos(array $cuenta): array
    {
        $sql = 'SELECT p.*, u.nombre AS cajero, a.nombre AS producto FROM pedidos p
                JOIN usuarios u ON u.id=p.cajero_id JOIN productos a ON a.id=p.producto_id';
        if ($cuenta['rol'] === 'Caja') {
            return $this->consultar($sql . ' WHERE p.cajero_id=? ORDER BY p.id DESC', [$cuenta['id']])->fetchAll();
        }
        return $this->consultar($sql . " WHERE p.estado='Pendiente' ORDER BY p.id")->fetchAll();
    }

    public function preparar(int $id): void
    {
        $cambio = $this->consultar(
            "UPDATE pedidos SET estado='Preparado' WHERE id=? AND estado='Pendiente'", [$id]
        );
        if ($cambio->rowCount() !== 1) {
            throw new DomainException('El pedido ya no está pendiente.', 409);
        }
    }
}
