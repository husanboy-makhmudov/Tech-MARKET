<?php

namespace frontend\controllers;

use common\models\Favorite;
use Yii;
use yii\web\Controller;
use yii\web\Response;

class FavoriteController extends Controller
{
    public function actionAdd($id)
    {
        if (Yii::$app->user->isGuest){
            return $this->redirect(['site/login']);
        }

        $exists = Favorite::findOne([
            'user_id' => Yii::$app->user->id,
            'product_id' => $id,
        ]);

        if (!$exists){
            $favorite = new Favorite([
                'user_id' => Yii::$app->user->id,
                'product_id' => $id,
                'created_at' => time(),
            ]);
            $favorite->save();
        }
        return $this->redirect(Yii::$app->request->referrer);
    }

    public function actionIndex()
    {
        $favorites = Favorite::find()
        ->where(['user_id' => Yii::$app->user->id])
        ->all();

        return $this->render('index', [
            'favorites' => $favorites,
        ]);
    }

    public function actionRemove($id)
    {
        if (Yii::$app->user->isGuest) {
            return $this->redirect(['site/login']);
        }

        $favorite = Favorite::findOne([
            'user_id' => Yii::$app->user->id,
            'product_id' => $id,
        ]);

        if ($favorite) {
            $favorite->delete();
        }

        return $this->redirect(Yii::$app->request->referrer);
    }

    public function actionRemoveAjax($id)
    {
        Yii::$app->response->format = Response::FORMAT_JSON;

        if (Yii::$app->user->isGuest) {
            return [
                'success' => false,
                'message' => 'Avval login qiling',
            ];
        }

        $favorite = Favorite::findOne([
            'user_id' => Yii::$app->user->id,
            'product_id' => $id,
        ]);

        if ($favorite) {
            $favorite->delete();

            $count = Favorite::find()
                ->where(['user_id' => Yii::$app->user->id])
                ->count();

            return [
                'success' => true,
                'id' => $id,
                'count' => $count,
            ];
        }

        return [
            'success' => false,
            'message' => 'Topilmadi',
        ];
    }


    public function actionAddAjax($id)
    {
        Yii::$app->response->format = Response::FORMAT_JSON;

        if (Yii::$app->user->isGuest) {
            return [
                'success' => false,
                'message' => 'Avval login qiling',
            ];
        }

        $exists = Favorite::findOne([
            'user_id' => Yii::$app->user->id,
            'product_id' => $id,
        ]);

        if (!$exists) {
            $favorite = new Favorite([
                'user_id' => Yii::$app->user->id,
                'product_id' => $id,
                'created_at' => time(),
            ]);
            $favorite->save(false);
        }

        $count = Favorite::find()
            ->where(['user_id' => Yii::$app->user->id])
            ->count();

        return [
            'success' => true,
            'id' => $id,
            'count' => $count,
        ];
    }

}