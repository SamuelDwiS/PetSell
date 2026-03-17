<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class CreateListingMessagesTable extends Migration
{
    public function up()
    {
        $this->forge->addField([
            'message_id' => [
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
            'sender_id' => [
                'type' => 'INT',
                'constraint' => 11,
                'unsigned' => true,
            ],
            'receiver_id' => [
                'type' => 'INT',
                'constraint' => 11,
                'unsigned' => true,
            ],
            'message_content' => [
                'type' => 'TEXT',
            ],
            'sent_at' => [
                'type' => 'DATETIME',
                'null' => true,
            ],
            'is_read' => [
                'type' => 'BOOLEAN',
                'default' => false,
            ],
            'created_at' => [
                'type' => 'DATETIME',
                'null' => true,
            ],
        ]);
        $this->forge->addKey('message_id', true);
        $this->forge->addForeignKey('listing_id', 'listings', 'listing_id', 'CASCADE', 'CASCADE');
        // $this->forge->addForeignKey('sender_id', 'users', 'user_id', 'CASCADE', 'CASCADE');
        // $this->forge->addForeignKey('receiver_id', 'users', 'user_id', 'CASCADE', 'CASCADE');
        $this->forge->addForeignKey('sender_id', 'users', 'id', 'CASCADE', 'CASCADE');
        $this->forge->addForeignKey('receiver_id', 'users', 'id', 'CASCADE', 'CASCADE');
        $this->forge->createTable('listing_messages');
    }

    public function down()
    {
        $this->forge->dropTable('listing_messages');
    }
}
