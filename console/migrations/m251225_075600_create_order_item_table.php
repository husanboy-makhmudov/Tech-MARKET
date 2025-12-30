<?php

use yii\db\Migration;

/**
 * Handles the creation of table `{{%order_item}}`.
 */
class m251225_075600_create_order_item_table extends Migration
{
    /**
     * {@inheritdoc}
     */
    public function safeUp()
    {
        $this->createTable('{{%order_item}}', [
            'id' => $this->primaryKey(),
            'order_id' => $this->integer()->notNull(),
            'product_id' => $this->integer()->notNull(),
            'price' => $this->decimal(12,2)->notNull(),
            'qty' => $this->integer()->notNull(),
        ]);

        $this->createIndex(
            'idx-order_item-order_id',
            '{{%order_item}}',
            'order_id'
        );

        $this->createIndex(
            'idx-order_item-product_id',
            '{{%order_item}}',
            'product_id'
        );

        $this->addForeignKey(
            'fk-order_item-order_id',
            '{{%order_item}}',
            'order_id',
            '{{%order}}',
            'id',
            'CASCADE',
            'CASCADE'
        );

        $this->addForeignKey(
            'fk-order_item-product_id',
            '{{%order_item}}',
            'product_id',
            '{{%product}}',
            'id',
            'RESTRICT',
            'CASCADE'
        );
    }

    /**
     * {@inheritdoc}
     */
    public function safeDown()
    {
        $this->dropForeignKey(
            'fk-order_item-order_id',
            '{{%order_item}}'
        );

        $this->dropForeignKey(
            'fk-order_item-product_id',
            '{{%order_item}}'
        );

        // ❗ Index larni
        $this->dropIndex(
            'idx-order_item-order_id',
            '{{%order_item}}'
        );

        $this->dropIndex(
            'idx-order_item-product_id',
            '{{%order_item}}'
        );

        // ❗ Oxiri table
        $this->dropTable('{{%order_item}}');
    }
}
