<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class CreateAnimalsImagesTable extends Migration
{
    public function up()
    {
        $this->forge->addField([
            'animal_image_id' => [
                'type' => 'INT',
                'constraint' => 11,
                'unsigned' => true,
                'auto_increment' => true,
            ],
            'animal_detail_id' => [
                'type' => 'INT',
                'constraint' => 11,
                'unsigned' => true,
            ],
            'image_path' => [
                'type' => 'VARCHAR',
                'constraint' => 255,
            ],
            'cover_image' => [
                'type' => 'BOOLEAN',
                'default' => false,
            ],
             'created_at' => [
                'type' => 'DATETIME',
                'null' => true,
            ],
        ]);
        $this->forge->addKey('animal_image_id', true);
        $this->forge->addForeignKey('animal_detail_id', 'animals_details', 'animal_detail_id', 'CASCADE', 'CASCADE');
        $this->forge->createTable('animals_images');
    }

    public function down()
    {
        $this->forge->dropTable('animals_images');
    }
}
