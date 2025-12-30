<?php

namespace frontend\controllers;

use common\models\Order;
use common\models\OrderItem;
use Yii;
use yii\web\Controller;

class CheckoutController extends Controller
{
    public function actionIndex()
    {


        $cart = Yii::$app->session->get('cart', []);

        if (empty($cart)) {
            return $this->redirect(['/cart/index']);
        }

        $order = new Order();

        $total = 0;
        foreach ($cart as $item) {
            $total += ($item['price'] ?? 0) * $item['qty'];
        }

        if ($order->load(Yii::$app->request->post())) {

            $order->total_price = $total;
            $order->status = Order::STATUS_NEW;
            $order->user_id = Yii::$app->user->isGuest ? null : Yii::$app->user->id;

            $transaction = Yii::$app->db->beginTransaction();

            try {
                if (!$order->save()) {
                    throw new \Exception('Order not saved');
                }

                foreach ($cart as $item) {
                    $orderItem = new OrderItem();
                    $orderItem->order_id = $order->id;
                    $orderItem->product_id = $item['id'];
                    $orderItem->price = $item['price'];
                    $orderItem->qty = $item['qty'];
                    $orderItem->save(false);
                }

                $transaction->commit();

                Yii::$app->session->remove('cart');

                return $this->redirect(['success', 'id' => $order->id]);

            } catch (\Exception $e) {
                $transaction->rollBack();
                throw $e;
            }
        }

        return $this->render('index', [
            'order' => $order,
            'cart'  => $cart,
            'total' => $total,
        ]);
    }

    public function actionSuccess($id)
    {
        return $this->render('success', [
            'id' => $id,
        ]);
    }

}
