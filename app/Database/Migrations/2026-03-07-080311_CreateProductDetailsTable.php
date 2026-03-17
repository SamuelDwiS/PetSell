<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;
use FFI;

class CreateProductDetailsTable extends Migration
{
    public function up()
    {
        $this->forge->addField([
            'product_detail_id' => [
                'type' => 'INT',
                'constraint' => 11,
                'unsigned' => true,
                'auto_increment' => true,
            ],
            'listing_id' => [
                'type' => 'INT',
                'constraint' => 11,
                'unsigned' => true,
            ],
            'brand' => [
                'type' => 'VARCHAR',
                'constraint' => 255,
            ],
            'price' => [
                'type' => 'DECIMAL',
                'constraint' => '10,2',
            ],
            'condition' => [
                'type' => 'VARCHAR',
                'constraint' => 50,
            ],
            'stock' => [
                'type' => 'INT',
                'constraint' => 11,
                'unsigned' => true,
            ],
            'weight' => [
                'type' => 'VARCHAR',
                'constraint' => 50,
            ],
             'dimensions' => [
                'type' => 'VARCHAR',
                'constraint' => 255,
            ],
             'color' => [
                'type' => 'VARCHAR',
                'constraint' => 50,
            ],
             'material' => [
                'type' => 'VARCHAR',
                'constraint' => 100,
            ],
             'created_at' => [
                'type' => 'DATETIME',
                'null' => true,
            ],
             'updated_at' => [
                'type' => 'DATETIME',
                'null' => true,
            ],
        ]);
        $this->forge->addKey('product_detail_id', true);
        $this->forge->addForeignKey('listing_id', 'listings', 'listing_id', 'CASCADE', 'CASCADE');
        $this->forge->createTable('product_details');
    }

    public function down()
    {
        $this->forge->dropTable('product_details');
    }
}

