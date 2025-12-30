<?php

use yii\db\Migration;

class m251228_044428_add_is_homepage_to_product extends Migration
{
    /**
     * {@inheritdoc}
     */
    public function safeUp()
    {
        $this->addColumn('{{%product}}', 'is_homepage',
            $this->tinyInteger(1)->defaultValue(0)->after('status')
        );

        $this->createIndex(
            'idx-product-is_homepage',
            '{{%product}}',
            'is_homepage'
        );
    }

    /**
     * {@inheritdoc}
     */
    public function safeDown()
    {
        $this->dropIndex('idx-product-is_homepage', '{{%product}}');
        $this->dropColumn('{{%product}}', 'is_homepage');
    }

    /*
    // Use up()/down() to run migration code without a transaction.
    public function up()
    {

    }

    public function down()
    {
        echo "m251228_044428_add_is_homepage_to_product cannot be reverted.\n";

        return false;
    }
    */
}
