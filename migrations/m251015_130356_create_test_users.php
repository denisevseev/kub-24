<?php

use yii\db\Migration;

class m251015_130356_create_test_users extends Migration
{
    /**
     * {@inheritdoc}
     */
    public function safeUp()
    {
        // Создаем тестовых пользователей
        $this->insert('{{%user}}', [
            'id' => 1,
            'username' => 'admin',
            'email' => 'admin@example.com',
            'password_hash' => Yii::$app->security->generatePasswordHash('admin123'),
            'role_id' => 1, // admin
        ]);
        
        $this->insert('{{%user}}', [
            'id' => 2,
            'username' => 'user1',
            'email' => 'user1@example.com',
            'password_hash' => Yii::$app->security->generatePasswordHash('user123'),
            'role_id' => 2, // user
        ]);
        
        $this->insert('{{%user}}', [
            'id' => 3,
            'username' => 'user2',
            'email' => 'user2@example.com',
            'password_hash' => Yii::$app->security->generatePasswordHash('user123'),
            'role_id' => 2, // user
        ]);
    }

    /**
     * {@inheritdoc}
     */
    public function safeDown()
    {
        echo "m251015_130356_create_test_users cannot be reverted.\n";

        return false;
    }

    /*
    // Use up()/down() to run migration code without a transaction.
    public function up()
    {

    }

    public function down()
    {
        echo "m251015_130356_create_test_users cannot be reverted.\n";

        return false;
    }
    */
}
