<?php

namespace console\controllers;

use Yii;
use yii\console\Controller;

class RbacController extends Controller
{
    public function actionInit()
    {
        $auth = Yii::$app->authManager;

        // 🔄 oldingilarni tozalash
        $auth->removeAll();

        // 🧩 PERMISSIONS
        $manageProducts = $auth->createPermission('manageProducts');
        $manageProducts->description = 'Mahsulotlarni boshqarish';
        $auth->add($manageProducts);

        $manageOrders = $auth->createPermission('manageOrders');
        $manageOrders->description = 'Buyurtmalarni boshqarish';
        $auth->add($manageOrders);

        // 👤 ROLES
        $admin = $auth->createRole('admin');
        $auth->add($admin);

        $user = $auth->createRole('user');
        $auth->add($user);

        // 🔗 role → permission
        $auth->addChild($admin, $manageProducts);
        $auth->addChild($admin, $manageOrders);

        // 🧷 admin user’ga beriladi (id = 1)
        $auth->assign($admin, 1);

        echo "✅ RBAC muvaffaqiyatli o‘rnatildi\n";
    }
}
