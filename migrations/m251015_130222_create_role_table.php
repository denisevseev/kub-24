<?php

use yii\db\Migration;

/**
 * Handles the creation of table `{{%role}}`.
 */
class m251015_130222_create_role_table extends Migration
{
    /**
     * {@inheritdoc}
     */
    public function safeUp()
    {
        $this->createTable('{{%role}}', [
            'id' => $this->primaryKey(),
            'name' => $this->string()->notNull()->unique(),
            'description' => $this->text(),
        ]);
        
        // Вставляем базовые роли
        $this->insert('{{%role}}', [
            'id' => 1,
            'name' => 'admin',
            'description' => 'Администратор системы'
        ]);
        
        $this->insert('{{%role}}', [
            'id' => 2,
            'name' => 'user',
            'description' => 'Обычный пользователь'
        ]);
    }

    /**
     * {@inheritdoc}
     */
    public function safeDown()
    {
        $this->dropTable('{{%role}}');
    }
}
