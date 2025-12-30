<?php

use yii\db\Migration;

/**
 * Handles the creation of table `{{%favorite}}`.
 */
class m251225_104711_create_favorite_table extends Migration
{
    /**
     * {@inheritdoc}
     */
    public function safeUp()
    {
        $this->createTable('{{%favorite}}', [
            'id' => $this->primaryKey(),
            'user_id' => $this->integer()->notNull(),
            'product_id' => $this->integer()->notNull(),
            'created_at' => $this->integer(),
        ]);

        $this->createIndex(
            'idx-favorite-user-product',
            '{{%favorite}}',
            ['user_id','product_id'],
            true
        );

        $this->addForeignKey(
            'fk-favorite-user',
            '{{%favorite}}',
            'user_id',
            '{{%user}}',
            'id',
            'CASCADE'
        );

        $this->addForeignKey(
            'fk-favorite-product',
            '{{%favorite}}',
            'product_id',
            '{{%product}}',
            'id',
            'CASCADE'
        );
    }

    /**
     * {@inheritdoc}
     */
    public function safeDown()
    {
        $this->dropForeignKey('fk-favorite-user', '{{%favorite}}');
        $this->dropForeignKey('fk-favorite-product', '{{%favorite}}');
        $this->dropTable('{{%favorite}}');
    }
}
