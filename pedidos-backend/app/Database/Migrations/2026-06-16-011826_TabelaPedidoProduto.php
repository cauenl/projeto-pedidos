<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class TabelaPedidoProduto extends Migration
{
    public function up()
    {
        $this->forge->addField([
            'id' => [
                'type'           => 'INT',
                'constraint'     => 11,
                'auto_increment' => true,
                'unsigned'       => true,
            ],
            // Chave estrangeira: referencia o id da tabela pedidos
            'id_pedido' => ['type' => 'INT', 'constraint' => 11],
            // Chave estrangeira: referencia o id da tabela produtos
            'id_produto' => ['type' => 'INT', 'constraint' => 11],
            // Quantos itens desse produto foram pedidos
            'quantidade' => ['type' => 'INT', 'constraint' => 11],
            // Preço no momento do pedido (pode mudar no futuro)
            'preco_unitario' => ['type' => 'FLOAT', 'constraint' => 11],
            'created_at' => ['type' => 'DATETIME', 'null' => true],
            'updated_at' => ['type' => 'DATETIME', 'null' => true],
            'deleted_at' => ['type' => 'DATETIME', 'null' => true],
        ]);

        $this->forge->addKey('id', true);
        $this->forge->createTable('pedido_produtos');
    }

    public function down()
    {
        $this->forge->dropTable('pedido_produtos');
    }
}
