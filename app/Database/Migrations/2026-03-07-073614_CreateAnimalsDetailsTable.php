<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class CreateAnimalsDetailsTable extends Migration
{
    public function up()
    {
        $this->forge->addField([
            'animal_detail_id' => [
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
            'breed' => [
                'type' => 'VARCHAR',
                'constraint' => 100,
                'null' => true,
            ],
            'age' => [
                'type' => 'VARCHAR',
                'constraint' => 50,
                'null' => true,
            ],
            'gender' => [
                'type' => 'VARCHAR',
                'constraint' => 50,
                'null' => true,
            ],
             'color' => [
                'type' => 'VARCHAR',
                'constraint' => 50,
                'null' => true,
            ],
             'weight' => [
                'type' => 'VARCHAR',
                'constraint' => 5,
                'null' => true, 
            ],
            'vaccination_status' => [
                'type' => 'VARCHAR',
                'constraint' => 50,
                'null' => true,
            ],
             'health_status' => [
                'type' => 'TEXT',
                'null' => true,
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
        $this->forge->addKey('animal_detail_id', true);
        $this->forge->addForeignKey('listing_id', 'listings', 'listing_id', 'CASCADE', 'CASCADE');
        $this->forge->createTable('animals_details');
    }

    public function down()
    {
        $this->forge->dropTable('animals_details');
    }
}
