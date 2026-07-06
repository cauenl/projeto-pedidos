<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class TabelaPedidos extends Migration
{
    public function up()
    {
        // addField define as colunas da tabela
        $this->forge->addField([
            'id' => [
                'type'           => 'INT',
                'constraint'     => 11,
                'auto_increment' => true,  // Número aumenta sozinho
                'unsigned'       => true,  // Apenas valores positivos
            ],
            'status' => [
                'type'       => 'VARCHAR',
                'constraint' => 255,
                'null'       => true,      // Permite valor nulo
            ],
            // Campos de controle de data (CI4 preenche automaticamente)
            'created_at' => ['type' => 'DATETIME', 'null' => true],
            'updated_at' => ['type' => 'DATETIME', 'null' => true],
            'deleted_at' => ['type' => 'DATETIME', 'null' => true],
        ]);

        // Define o campo 'id' como chave primária
        $this->forge->addKey('id', true);

        // Cria a tabela com o nome 'pedidos'
        $this->forge->createTable('pedidos');
    }

    // down() é chamado para DESFAZER a migration (apaga a tabela)
    public function down()
    {
        $this->forge->dropTable('pedidos');
    }
}

