<?php

use yii\db\Migration;
use common\models\User;

class m251230_042135_seed_admin_user extends Migration
{
    /**
     * {@inheritdoc}
     */
    public function safeUp()
    {
        $auth = Yii::$app->authManager;

        /** ======================
         * 1. ADMIN ROLE
         * ====================== */
        $adminRole = $auth->getRole('admin');
        if (!$adminRole) {
            $adminRole = $auth->createRole('admin');
            $adminRole->description = 'Administrator';
            $auth->add($adminRole);
        }

        /** ======================
         * 2. ADMIN USER
         * ====================== */
        $admin = User::findOne(['username' => 'admin']);

        if (!$admin) {
            $admin = new User();
            $admin->username = 'admin';
            $admin->email = 'admin@example.com';
            $admin->setPassword('admin123');
            $admin->generateAuthKey();
            $admin->status = User::STATUS_ACTIVE;
            $admin->created_at = time();
            $admin->updated_at = time();
            $admin->save(false);
        }

        /** ======================
         * 3. ROLE ASSIGN
         * ====================== */
        if (!$auth->getAssignment('admin', $admin->id)) {
            $auth->assign($adminRole, $admin->id);
        }

        echo "Admin user seeded successfully.\n";
    }

    public function safeDown()
    {
        echo "Seed rollback is disabled.\n";
        return false;
    }

    /*
    // Use up()/down() to run migration code without a transaction.
    public function up()
    {

    }

    public function down()
    {
        echo "m251230_042135_seed_admin_user cannot be reverted.\n";

        return false;
    }
    */
}
