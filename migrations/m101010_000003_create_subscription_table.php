<?php

use yii\db\Migration;

class m101010_000003_create_subscription_table extends Migration
{
    public function safeUp()
    {
        $this->createTable('{{%subscription}}', [
            'id' => $this->primaryKey(),
            'author_id' => $this->integer()->notNull(),
            'phone' => $this->string(20)->notNull(),
            'created_at' => $this->timestamp()->defaultExpression('CURRENT_TIMESTAMP'),
        ]);

        $this->addForeignKey('fk_subscription_author_id', '{{%subscription}}', 'author_id', '{{%author}}', 'id', 'CASCADE', 'CASCADE');
    }

    public function safeDown()
    {
        $this->dropForeignKey('fk_subscription_author_id', '{{%subscription}}');
        $this->dropTable('{{%subscription}}');
    }
}