<?php

use yii\db\Migration;

/**
 * Handles the creation of table `{{%products}}`.
 */
class m251015_130226_create_products_table extends Migration
{
    /**
     * {@inheritdoc}
     */
    public function safeUp()
    {
        $this->createTable('{{%products}}', [
            'id' => $this->primaryKey(),
            'name' => $this->string()->notNull(),
            'description' => $this->text(),
            'price' => $this->decimal(10, 2)->notNull(),
            'category' => $this->string()->notNull(),
            'created_at' => $this->timestamp()->defaultExpression('CURRENT_TIMESTAMP'),
        ]);
        
        // Вставляем тестовые данные
        $this->insert('{{%products}}', [
            'name' => 'Ноутбук ASUS',
            'description' => 'Игровой ноутбук с видеокартой RTX 4060',
            'price' => 89999.00,
            'category' => 'Электроника'
        ]);
        
        $this->insert('{{%products}}', [
            'name' => 'iPhone 15',
            'description' => 'Смартфон Apple iPhone 15 128GB',
            'price' => 79999.00,
            'category' => 'Электроника'
        ]);
        
        $this->insert('{{%products}}', [
            'name' => 'Книга "PHP для начинающих"',
            'description' => 'Учебник по программированию на PHP',
            'price' => 1500.00,
            'category' => 'Книги'
        ]);
        
        $this->insert('{{%products}}', [
            'name' => 'Кофе "Арабика"',
            'description' => 'Зерновой кофе высшего качества',
            'price' => 800.00,
            'category' => 'Продукты'
        ]);
    }

    /**
     * {@inheritdoc}
     */
    public function safeDown()
    {
        $this->dropTable('{{%products}}');
    }
}
