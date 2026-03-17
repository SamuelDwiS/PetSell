<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class CreateListingsTable extends Migration
{
    public function up()
    {
        $this->forge->addField([
            'listing_id' => [
                'type' => 'INT',
                'constraint' => 11,
                'unsigned' => true,
                'auto_increment' => true,
            ],
            'user_id' => [
                'type' => 'INT',
                'constraint' => 11,
                'unsigned' => true,
            ],
            'category_id' => [
                'type' => 'INT',
                'constraint' => 11,
                'unsigned' => true,
            ],
            'title' => [
                'type' => 'VARCHAR',
                'constraint' => 255,
            ],
            'description' => [
                'type' => 'TEXT',
            ],
            'price' => [
                'type' => 'DECIMAL',
                'constraint' => '10,2',
            ],
            'city_location' => [
                'type' => 'VARCHAR',
                'constraint' => 100,
            ],
            'view_count' => [
                'type' => 'INT',
                'constraint' => 11,
                'unsigned' => true,
                'default' => 0,
            ],
            'listing_status' => [
                'type' => 'VARCHAR',
                'constraint' => 20,
                'default' => 'available',
            ],
            'listing_type' => [
                'type' => 'VARCHAR',
                'constraint' => 20,
                'default' => 'available',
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
        $this->forge->addKey('listing_id', true);
        // $this->forge->addForeignKey('user_id', 'users', 'user_id', 'CASCADE', 'CASCADE');
        $this->forge->addForeignKey('user_id', 'users', 'id', 'CASCADE', 'CASCADE');
        $this->forge->addForeignKey('category_id', 'categories', 'category_id', 'SET NULL', 'CASCADE');
        $this->forge->createTable('listings');
    }

    public function down()
    {
        $this->forge->dropTable('listings');
    }
}
