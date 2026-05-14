<?php

use yii\db\Migration;

class m101010_000002_create_author_book_table extends Migration
{
    public function safeUp()
    {
        $this->createTable('{{%author_book}}', [
            'id' => $this->primaryKey(),
            'book_id' => $this->integer()->notNull(),
            'author_id' => $this->integer()->notNull(),
        ]);

        $this->addForeignKey('fk_author_book_book_id', '{{%author_book}}', 'book_id', '{{%book}}', 'id', 'CASCADE', 'CASCADE');
        $this->addForeignKey('fk_author_book_author_id', '{{%author_book}}', 'author_id', '{{%author}}', 'id', 'CASCADE', 'CASCADE');
    }

    public function safeDown()
    {
        $this->dropForeignKey('fk_author_book_author_id', '{{%author_book}}');
        $this->dropForeignKey('fk_author_book_book_id', '{{%author_book}}');
        $this->dropTable('{{%author_book}}');
    }
}