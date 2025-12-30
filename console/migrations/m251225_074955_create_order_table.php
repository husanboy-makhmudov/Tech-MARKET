<?php

use yii\db\Migration;

/**
 * Handles the creation of table `{{%order}}`.
 */
class m251225_074955_create_order_table extends Migration
{
    /**
     * {@inheritdoc}
     */
    public function safeUp()
    {
        $this->createTable('{{%order}}', [
            'id' => $this->primaryKey(),
            'user_id' => $this->integer()->null(),
            'fullname' => $this->string()->notNull(),
            'phone' => $this->string(30)->notNull(),
            'address' => $this->text()->notNull(),
            'total_price' => $this->decimal(12,2)->notNull(),
            'status' => $this->tinyInteger()->defaultValue(0), // 0=new
            'created_at' => $this->integer(),
            'updated_at' => $this->integer(),
        ]);

        $this->createIndex(
            'idx-order-user_id',
            '{{%order}}',
            'user_id'
        );

        $this->createIndex(
            'idx-order-status',
            '{{%order}}',
            'status'
        );

        // 🔹 FOREIGN KEY → user
        $this->addForeignKey(
            'fk-order-user_id',
            '{{%order}}',
            'user_id',
            '{{%user}}',
            'id',
            'SET NULL',
            'CASCADE'
        );
    }

    /**
     * {@inheritdoc}
     */
    public function safeDown()
    {
        $this->dropForeignKey(
            'fk-order-user_id',
            '{{%order}}'
        );

        // ❗ Keyin index larni
        $this->dropIndex(
            'idx-order-user_id',
            '{{%order}}'
        );

        $this->dropIndex(
            'idx-order-status',
            '{{%order}}'
        );

        // ❗ Oxiri table
        $this->dropTable('{{%order}}');
    }
}
