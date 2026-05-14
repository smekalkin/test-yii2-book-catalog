<?php

use yii\db\Migration;

class m101010_000004_create_user_table extends Migration
{
    public function safeUp()
    {
        $this->createTable('{{%user}}', [
            'id' => $this->primaryKey(),
            'username' => $this->string(255)->notNull(),
            'password_hash' => $this->string(255)->notNull(),
            'auth_key' => $this->string(255),
            'access_token' => $this->string(255),
            'created_at' => $this->timestamp()->defaultExpression('CURRENT_TIMESTAMP'),
            'updated_at' => $this->timestamp()->defaultExpression('CURRENT_TIMESTAMP'),
        ]);

        $this->createIndex('idx_user_username', '{{%user}}', 'username', true);
    }

    public function safeDown()
    {
        $this->dropIndex('idx_user_username', '{{%user}}');
        $this->dropTable('{{%user}}');
    }
}