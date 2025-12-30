<?php

namespace backend\controllers;

use backend\models\OrderSearch;
use common\models\Order;
use Yii;
use yii\data\ActiveDataProvider;
use yii\filters\AccessControl;
use yii\web\NotFoundHttpException;

class OrderController extends BaseController
{

    public function behaviors()
    {
        return [
            'access' => [
                'class' => AccessControl::class,
                'rules' => [
                   [
                       'allow' => true,
                       'roles' => ['admin'],
                   ]
                ]
            ]
        ];
    }

    public function actionIndex()
    {
        $searchModel = new OrderSearch();
        $dataProvider = $searchModel->search(Yii::$app->request->queryParams);
        $dataProvider->pagination->pageSize = 5;

        return $this->render('index', [
            'searchModel' => $searchModel,
            'dataProvider' => $dataProvider,
        ]);
    }

    public function actionView($id)
    {
        $order = Order::findOne($id);

        if (!$order) {
            throw new NotFoundHttpException('Buyurtma topilmadi!');
        }

        return $this->render('view', [
            'order' => $order,
        ]);
    }

    // 🔥 STATUSNI TEZ O‘ZGARTIRISH (admin uchun eng qulay)
    public function actionChangeStatus($id, $status)
    {
        if (!in_array($status, [
            Order::STATUS_NEW,
            Order::STATUS_PAID,
            Order::STATUS_CANCELLED,
            Order::STATUS_DELIVERED,
        ])) {
            throw new NotFoundHttpException('Noto‘g‘ri status');
        }

        $order = Order::findOne($id);

        if (!$order) {
            throw new NotFoundHttpException('Buyurtma topilmadi!');
        }

        $order->status = $status;
        $order->save(false);

        Yii::$app->session->setFlash('success', 'Status yangilandi');
        return $this->redirect(Yii::$app->request->referrer);
    }
}
