<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class AdicionarTotemIdPedidos extends Migration
{
    public function up()
    {
        $this->forge->addColumn('pedidos', [
            // Identificador do totem — VARCHAR para aceitar formatos como "T01", "CAIXA-1"
            'totem_id' => [
                'type'       => 'VARCHAR',
                'constraint' => 50,
                // null: true permite pedidos sem totem (compatibilidade com dados antigos)
                'null'       => true,
                'after'      => 'id',
            ],
        ]);
    }

    public function down()
    {
        $this->forge->dropColumn('pedidos', 'totem_id');
    }
}
