<?php
require_once __DIR__ . '/../config/db.php';

class Propiedad {
    private $db;

    public function __construct() {
        $this->db = Database::connect();
    }

    public function listarConFiltros($filtros = []) {
        $sql = "SELECT p.*, t.nombre AS tipo_nombre, u.nombre AS agente_nombre 
                FROM propiedades p
                INNER JOIN tipos_propiedad t ON p.tipo_id = t.id
                INNER JOIN usuarios u ON p.agente_id = u.id
                WHERE p.estado = 'disponible'";
        $params = [];

        if (!empty($filtros['operacion'])) {
            $sql .= " AND p.operacion = :operacion";
            $params[':operacion'] = $filtros['operacion'];
        }
        if (!empty($filtros['tipo_id'])) {
            $sql .= " AND p.tipo_id = :tipo_id";
            $params[':tipo_id'] = $filtros['tipo_id'];
        }
        if (!empty($filtros['ciudad'])) {
            $sql .= " AND p.ciudad LIKE :ciudad";
            $params[':ciudad'] = '%' . $filtros['ciudad'] . '%';
        }
        if (!empty($filtros['precio_max'])) {
            $sql .= " AND p.precio <= :precio_max";
            $params[':precio_max'] = $filtros['precio_max'];
        }

        $sql .= " ORDER BY p.fecha_publicacion DESC";
        $stmt = $this->db->prepare($sql);
        $stmt->execute($params);
        return $stmt->fetchAll();
    }

    public function obtenerPorId($id) {
        $sql = "SELECT p.*, t.nombre AS tipo_nombre, u.nombre AS agente_nombre, u.telefono AS agente_tel, u.email AS agente_email
                FROM propiedades p
                INNER JOIN tipos_propiedad t ON p.tipo_id = t.id
                INNER JOIN usuarios u ON p.agente_id = u.id
                WHERE p.id = :id";
        $stmt = $this->db->prepare($sql);
        $stmt->execute([':id' => $id]);
        return $stmt->fetch();
    }

    public function crear($datos) {
        $sql = "INSERT INTO propiedades (agente_id, tipo_id, titulo, descripcion, operacion, precio, ciudad, direccion, habitaciones, banos, superficie_m2, imagen_principal)
                VALUES (:agente_id, :tipo_id, :titulo, :descripcion, :operacion, :precio, :ciudad, :direccion, :habitaciones, :banos, :superficie_m2, :imagen_principal)";
        $stmt = $this->db->prepare($sql);
        return $stmt->execute($datos);
    }

    public function agendarCita($datos) {
        $sql = "INSERT INTO citas (propiedad_id, cliente_nombre, cliente_email, cliente_telefono, fecha_cita, mensaje)
                VALUES (:propiedad_id, :cliente_nombre, :cliente_email, :cliente_telefono, :fecha_cita, :mensaje)";
        $stmt = $this->db->prepare($sql);
        return $stmt->execute($datos);
    }
}