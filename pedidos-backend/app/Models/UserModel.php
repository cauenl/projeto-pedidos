<?php

namespace App\Models;

use CodeIgniter\Model;

class UserModel extends Model
{
    protected $table         = 'usuarios';
    protected $primaryKey    = 'id';
    protected $returnType    = 'array';
    protected $allowedFields  = ['nome', 'email', 'senha', 'tipo', 'bloqueado'];
    protected $useTimestamps = true;
    protected $useSoftDeletes = true;

    // Busca um usuário pelo e-mail (usado no login)
    public function buscarPorEmail($email)
    {
        return $this->where('email', $email)->first();
    }
}
