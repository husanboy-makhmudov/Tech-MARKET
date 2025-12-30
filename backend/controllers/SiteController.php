<?php

namespace backend\controllers;

use common\models\LoginForm;
use common\models\Order;
use Yii;
use yii\filters\VerbFilter;
use yii\filters\AccessControl;
use yii\web\Controller;
use yii\web\Response;

/**
 * Site controller
 */
class SiteController extends Controller
{
    /**
     * {@inheritdoc}
     */
    public function behaviors()
    {
        return [
            'access' => [
                'class' => AccessControl::class,
                'rules' => [
                    [
                        'actions' => ['login', 'error'],
                        'allow' => true,
                    ],
                    [
                        'actions' => ['logout', 'index'],
                        'allow' => true,
                        'roles' => ['@'],
                    ],
                ],
            ],
            'verbs' => [
                'class' => VerbFilter::class,
                'actions' => [
                    'logout' => ['post'],
                ],
            ],
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function actions()
    {
        return [
            'error' => [
                'class' => \yii\web\ErrorAction::class,
            ],
        ];
    }

    /**
     * Displays homepage.
     *
     * @return string
     */
    public function actionIndex()
    {
        $totalOrders = Order::find()->count();

        $newOrders = Order::find()
            ->where(['status' => Order::STATUS_NEW])
            ->count();

        $paidOrders = Order::find()
            ->where(['status' => Order::STATUS_PAID])
            ->count();

        $cancelledOrders = Order::find()
            ->where(['status' => Order::STATUS_CANCELLED])
            ->count();

        $deliveredOrders = Order::find()
        ->where(['status' => Order::STATUS_DELIVERED])
        ->count();

        $totalIncome = Order::find()
            ->where(['in', 'status', [
                Order::STATUS_PAID,
                Order::STATUS_DELIVERED,
            ]])
            ->sum('total_price');

        return $this->render('index', [
            'totalOrders'     => $totalOrders,
            'newOrders'       => $newOrders,
            'paidOrders'      => $paidOrders,
            'cancelledOrders' => $cancelledOrders,
            'totalIncome'     => $totalIncome ?? 0,
            'deliveredOrders' => $deliveredOrders,
        ]);
    }

    /**
     * Login action.
     *
     * @return string|Response
     */
    public function actionLogin()
    {
        if (!Yii::$app->user->isGuest) {
            return $this->goHome();
        }

        $this->layout = 'blank';

        $model = new LoginForm();
        if ($model->load(Yii::$app->request->post()) && $model->login()) {
            return $this->goBack();
        }

        $model->password = '';

        return $this->render('login', [
            'model' => $model,
        ]);
    }

    /**
     * Logout action.
     *
     * @return Response
     */
    public function actionLogout()
    {
        Yii::$app->user->logout();

        return $this->goHome();
    }
}
