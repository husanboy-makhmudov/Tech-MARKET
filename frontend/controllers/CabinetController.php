<?php

namespace frontend\controllers;

use common\models\Order;
use yii\data\ActiveDataProvider;
use yii\filters\AccessControl;
use yii\web\Controller;
use yii\web\NotFoundHttpException;

class CabinetController extends Controller
{
    public function behaviors()
    {
        return [
            'access' => [
                'class' => AccessControl::class,
                'rules' => [
                    [
                        'allow' => true,
                        'roles' =>['@']
                    ]
                ]
            ]
        ];
    }


    public function actionOrders()
    {
        $dataProvider = new ActiveDataProvider([
            'query' => Order::find()
                ->where(['user_id' => \Yii::$app->user->id])
                ->orderBy(['id' => SORT_DESC]),
            'pagination' => [
                'pageSize' => 10,
            ]
        ]);

        return $this->render('orders', [
            'dataProvider' => $dataProvider,
        ]);
    }

    public function actionOrderView($id)
    {
        $order = Order::find()
        ->where([
            'id' => $id,
            'user_id' => \Yii::$app->user->id
        ])->one();

        if (!$order){
            throw new NotFoundHttpException('Buyurtma topilmadi!');
        }
        return $this->render('order-view', [
            'order' => $order,
        ]);
    }

}