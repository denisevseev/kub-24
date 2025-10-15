<?php

use yii\db\Migration;

/**
 * Handles the creation of table `{{%orders}}`.
 */
class m251015_130229_create_orders_table extends Migration
{
    /**
     * {@inheritdoc}
     */
    public function safeUp()
    {
        $this->createTable('{{%orders}}', [
            'id' => $this->primaryKey(),
            'user_id' => $this->integer()->notNull(),
            'product_id' => $this->integer()->notNull(),
            'quantity' => $this->integer()->notNull()->defaultValue(1),
            'total_price' => $this->decimal(10, 2)->notNull(),
            'status' => $this->string()->notNull()->defaultValue('pending'),
            'created_at' => $this->timestamp()->defaultExpression('CURRENT_TIMESTAMP'),
        ]);
        
        // Вставляем тестовые данные
        $this->insert('{{%orders}}', [
            'user_id' => 1,
            'product_id' => 1,
            'quantity' => 1,
            'total_price' => 89999.00,
            'status' => 'completed'
        ]);
        
        $this->insert('{{%orders}}', [
            'user_id' => 2,
            'product_id' => 2,
            'quantity' => 2,
            'total_price' => 159998.00,
            'status' => 'pending'
        ]);
        
        $this->insert('{{%orders}}', [
            'user_id' => 1,
            'product_id' => 3,
            'quantity' => 3,
            'total_price' => 4500.00,
            'status' => 'shipped'
        ]);
    }

    /**
     * {@inheritdoc}
     */
    public function safeDown()
    {
        $this->dropTable('{{%orders}}');
    }
}
