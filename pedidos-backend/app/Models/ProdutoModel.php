<?php

namespace App\Models;

use CodeIgniter\Model;

class ProdutoModel extends Model {
    // Nome da tabela no banco de dados 
    protected $table = 'produtos';
    protected $primaryKey = 'id';

    //Formato de retorno dos dados: 'array' ou 'object'
    protected $returnType = 'array';

    // Campos que podem ser inseridos/atualizados(proteção contra mass assignement)
    protected $allowedFields = ['nome', 'descricao', 'preco', 'categoria', 'imagem'];

    // Habiliota o preenchimento automático de created_at e updated_at
    protected $useTimestamps = true;

    // Habilita o soft delete: ao deletar, preenche deleted_at em vez de apaga
    protected $useSoftDeletes = true;
}