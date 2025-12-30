<?php

use yii\db\Migration;
use yii\db\Query;

class m251230_044149_seed_category_table extends Migration
{
    /**
     * {@inheritdoc}
     */
    public function safeUp()
    {
        $time = time();

        /** ======================
         * MAIN CATEGORIES
         * ====================== */
        $mainCategories = [
            'Noutbuklar',
            'Naushniklar',
            'Telefonlar',
            'Televizorlar',
        ];

        $categoryIds = [];

        foreach ($mainCategories as $name) {
            $exists = (new Query())
                ->from('{{%category}}')
                ->where(['name' => $name, 'parent_id' => null])
                ->one();

            if (!$exists) {
                $this->insert('{{%category}}', [
                    'name' => $name,
                    'parent_id' => null,
                    'status' => 1,
                    'created_at' => $time,
                    'updated_at' => $time,
                ]);

                $categoryIds[$name] = $this->db->getLastInsertID();
            } else {
                $categoryIds[$name] = $exists['id'];
            }
        }

        /** ======================
         * SUB CATEGORIES
         * ====================== */
        $subCategories = [
            'Noutbuklar' => ['HP', 'Lenovo', 'Macbook', 'Acer'],
            'Naushniklar' => ['Apple (AirPods)', 'Redmi Airdots', 'Samsung', 'Quloqchinlar'],
            'Telefonlar' => ['iPhone', 'Redmi', 'Samsung', 'Huawei'],
            'Televizorlar' => ['Samsung', 'LG', 'Artel', 'Hisense'],
        ];

        foreach ($subCategories as $parentName => $items) {
            $parentId = $categoryIds[$parentName];

            foreach ($items as $childName) {
                $exists = (new Query())
                    ->from('{{%category}}')
                    ->where([
                        'name' => $childName,
                        'parent_id' => $parentId
                    ])
                    ->one();

                if (!$exists) {
                    $this->insert('{{%category}}', [
                        'name' => $childName,
                        'parent_id' => $parentId,
                        'status' => 1,
                        'created_at' => $time,
                        'updated_at' => $time,
                    ]);
                }
            }
        }

        echo "Categories seeded successfully.\n";
    }

    public function safeDown()
    {
        echo "Category seeder rollback disabled.\n";
        return false;
    }

    /*
    // Use up()/down() to run migration code without a transaction.
    public function up()
    {

    }

    public function down()
    {
        echo "m251230_044149_seed_category_table cannot be reverted.\n";

        return false;
    }
    */
}
