<?php 


class User
{
	private $db;

	public function __construct()
	{
		$conn = new connection();
		$this->db = $conn->connect();
	}

	public function getUserByEmail($email)
	{
	    $stmt = $this->db->prepare("
	        SELECT u.*, r.nombre AS rol_nombre 
	        FROM usuarios u
	        INNER JOIN roles r ON u.rol_id = r.id
	        WHERE u.correo = :email LIMIT 1
	    ");
	    $stmt->execute(['email' => $email]);
	    return $stmt->fetch();
	}

	public function createUser($correo, $password)
	{
		$passwordHash = password_hash($password, PASSWORD_DEFAULT);

		$stmt = $this->db->prepare("INSERT INTO usuarios (correo, password) VALUES (:correo, :password)");
		return $stmt->execute([
			'correo' => $correo,
			'password' => $passwordHash
		]);
	}

// Cambiar el estado entre 'activo' y 'suspendido'
public function toggleUserStatus($userId)
{
    $stmt = $this->db->prepare("
        UPDATE usuarios 
        SET estado = CASE 
            WHEN estado = 'activo' THEN 'suspendido' 
            ELSE 'activo' 
        END 
        WHERE id = :id AND rol_id != 1
    ");
    return $stmt->execute(['id' => $userId]);
}

// Actualizar getAllUsers para incluir el estado
public function getAllUsers()
{
    $stmt = $this->db->prepare("
        SELECT u.id, u.nombre, u.correo, u.estado, r.nombre AS rol_nombre 
        FROM usuarios u
        INNER JOIN roles r ON u.rol_id = r.id
        ORDER BY u.id DESC
    ");
    $stmt->execute();
    return $stmt->fetchAll();
}
	public function createUserByAdmin($nombre, $correo, $password, $rolId = 2)
	{
	    $stmt = $this->db->prepare("
	        INSERT INTO usuarios (nombre, correo, password, rol_id) 
	        VALUES (:nombre, :correo, :password, :rol_id)
	    ");
	    return $stmt->execute([
	        'nombre'   => $nombre,
	        'correo'   => $correo,
	        'password' => password_hash($password, PASSWORD_DEFAULT),
	        'rol_id'   => $rolId
	    ]);
	}

	/* public function storeUserByAdmin()
    {
        if (($_SESSION['user_role'] ?? '') !== 'superadmin') {
            header('Location: index.php?action=dashboard');
            exit;
        }

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $nombre   = trim($_POST['nombre'] ?? '');
            $correo   = trim($_POST['correo'] ?? '');
            $password = trim($_POST['password'] ?? '');
            $rolId    = intval($_POST['rol_id'] ?? 2);

            if (!empty($correo) && !empty($password)) {
                $this->userModel->createUserByAdmin($nombre, $correo, $password, $rolId);
            }

            header('Location: index.php?action=config&tab=usuarios&status=created');
            exit;
        }
    }*/

	public function updateUser($userId, $datos = []) 
	{
	    $fields = [];
	    $params = ['id' => $userId];

	    if (!empty($datos['nombre'])) {
	        $fields[] = "nombre = :nombre";
	        $params['nombre'] = $datos['nombre'];
	    }

	    if (!empty($datos['password'])) {
	        $fields[] = "password = :password";
	        $params['password'] = password_hash($datos['password'], PASSWORD_DEFAULT);
	    }

	    if (isset($datos['foto'])) {
	        $fields[] = "foto = :foto";
	        $params['foto'] = $datos['foto'];
	    }

	    if (isset($datos['seccion_trabajo'])) {
	        $fields[] = "seccion_trabajo = :seccion_trabajo";
	        $params['seccion_trabajo'] = $datos['seccion_trabajo'];
	    }

	    if (!empty($datos['fecha_nacimiento'])) {
	        $fields[] = "fecha_nacimiento = :fecha_nacimiento";
	        $params['fecha_nacimiento'] = $datos['fecha_nacimiento'];
	    }

	    if (!empty($datos['cedula'])) {
	        $fields[] = "cedula = :cedula";
	        $params['cedula'] = $datos['cedula'];
	    }

	    if (empty($fields)) {
	        return false;
	    }

	    $sql = "UPDATE usuarios SET " . implode(', ', $fields) . " WHERE id = :id";
	    $stmt = $this->db->prepare($sql);
	    return $stmt->execute($params);
	}

	// Método utilitario para verificar si la cédula ya pertenece a otro usuario
	public function isCedulaTaken($cedula, $currentUserId) 
	{
	    $stmt = $this->db->prepare("SELECT id FROM usuarios WHERE cedula = :cedula AND id != :id LIMIT 1");
	    $stmt->execute(['cedula' => $cedula, 'id' => $currentUserId]);
	    return (bool) $stmt->fetch();
	}

}

 ?>