<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    use HasFactory, Notifiable;

    protected $fillable = [
        'rol_id',
        'estado',
        'name',
        'email',
        'password',
        'foto',
        'seccion_trabajo',
        'fecha_nacimiento',
        'cedula',
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

<<<<<<< HEAD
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
=======
    protected function casts(): array
>>>>>>> 00cd25f (porteo a Laravel)
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed', // Laravel hashea automáticamente al guardar
            'fecha_nacimiento' => 'date', // Instancia de Carbon automática
        ];
    }

    // Relaciones
    public function role(): BelongsTo
    {
        return $this->belongsTo(Role::class, 'rol_id');
    }

    public function agendaEventos(): HasMany
    {
        return $this->hasMany(AgendaEvento::class, 'user_id');
    }

    // Helpers de acceso y estado
    public function isSuperAdmin(): bool
    {
        return $this->role?->nombre === 'superadmin';
    }

    public function isActivo(): bool
    {
        return $this->estado === 'activo';
    }

    // Accesor: $user->edad (reemplaza tu función obtenerEdad() usando Carbon)
    public function getEdadAttribute(): ?int
    {
        return $this->fecha_nacimiento?->age;
    }
}