<?php

namespace frontend\controllers;

use common\models\Product;
use Yii;
use yii\web\Controller;
use yii\web\NotFoundHttpException;
use yii\web\Response;

class CartController extends Controller
{

    public function actionIndex()
    {
        $cart = Yii::$app->session->get('cart', []);
        return $this->render('index', [
            'cart' => $cart,
        ]);
    }


    public function actionAddAjax($id)
    {
        Yii::$app->response->format = Response::FORMAT_JSON;

        $this->addToCart($id);

        return [
            'success' => true,
            'count' => $this->getCartCount(),
            'message' => 'Mahsulot korzinkaga qo‘shildi',
        ];
    }

    public function actionRemove($id)
    {
        $session = Yii::$app->session;
        $cart = $session->get('cart', []);

        if (isset($cart[$id])) {
            unset($cart[$id]);
            $session->set('cart', $cart);
        }

        return $this->redirect(['index']);
    }

    public function actionClear()
    {
        Yii::$app->session->remove('cart');
        return $this->redirect(['index']);
    }


    protected function addToCart($id)
    {
        $product = Product::findOne([
            'id' => $id,
            'status' => Product::STATUS_ACTIVE,
        ]);

        if (!$product) {
            throw new NotFoundHttpException('Product not found');
        }

        $session = Yii::$app->session;
        $cart = $session->get('cart', []);

        if (isset($cart[$id])) {
            $cart[$id]['qty']++;
        } else {
            $cart[$id] = [
                'id' => $product->id,
                'name' => $product->name,
                'qty' => 1,
                'price' => $product->price,
                'image' => $product->image ?? null,
            ];
        }

        $session->set('cart', $cart);
    }


    protected function getCartCount()
    {
        $cart = Yii::$app->session->get('cart', []);
        $count = 0;

        foreach ($cart as $item) {
            $count += $item['qty'];
        }

        return $count;
    }

    public function actionPlus($id)
    {
        $cart = Yii::$app->session->get('cart', []);

        if (isset($cart[$id])) {
            $cart[$id]['qty']++;
            Yii::$app->session->set('cart', $cart);
        }

        return $this->redirect(['index']);
    }


    public function actionMinus($id)
    {
        $cart = Yii::$app->session->get('cart', []);

        if (isset($cart[$id])) {
            $cart[$id]['qty']--;

            if ($cart[$id]['qty'] <= 0) {
                unset($cart[$id]);
            }

            Yii::$app->session->set('cart', $cart);
        }

        return $this->redirect(['index']);
    }


    public function actionPlusAjax($id)
    {
        Yii::$app->response->format = Response::FORMAT_JSON;

        $cart = Yii::$app->session->get('cart', []);

        if (!isset($cart[$id])) {
            return ['success' => false];
        }

        $cart[$id]['qty']++;
        Yii::$app->session->set('cart', $cart);

        return $this->buildCartResponse($cart, $id);
    }


    public function actionMinusAjax($id)
    {
        Yii::$app->response->format = Response::FORMAT_JSON;

        $cart = Yii::$app->session->get('cart', []);

        if (!isset($cart[$id])) {
            return ['success' => false];
        }

        $cart[$id]['qty']--;

        if ($cart[$id]['qty'] <= 0) {
            unset($cart[$id]);
        }

        Yii::$app->session->set('cart', $cart);

        return $this->buildCartResponse($cart, $id);
    }


    protected function buildCartResponse($cart, $id)
    {
        $total = 0;
        $count = 0;

        foreach ($cart as $item) {
            $total += $item['price'] * $item['qty'];
            $count += $item['qty'];
        }

        return [
            'success' => true,
            'id' => $id,
            'qty' => $cart[$id]['qty'] ?? 0,
            'total' => $total,
            'count' => $count,
            'removed' => !isset($cart[$id]),
        ];
    }


    public function actionCheckout()
    {
        if (Yii::$app->user->isGuest) {
            Yii::$app->session->setFlash(
                'checkout-warning',
                'Buyurtma berish uchun avval ro‘yxatdan o‘ting yoki login qiling'
            );

            return $this->redirect(['/cart/index']);
        }

        return $this->redirect(['/checkout/index']);
    }


}
