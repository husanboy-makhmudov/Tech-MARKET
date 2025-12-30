<?php

namespace frontend\controllers;

use common\models\Category;
use common\models\Product;
use frontend\models\ProductSearch;
use Yii;
use yii\data\ActiveDataProvider;
use yii\web\Controller;
use yii\web\NotFoundHttpException;

class ProductController extends Controller
{
    public function actionIndex($id)
    {
        $category = Category::findOne([
            'id' => $id,
            'status' => Category::STATUS_ACTIVE,
        ]);

        if (!$category) {
            throw new NotFoundHttpException('Kategoria topilmadi');
        }

        $dataProvider = new ActiveDataProvider([
            'query' => Product::find()
            ->where([
                'category_id' => $category->id,
                'status' => Product::STATUS_ACTIVE,
                ]),
            'pagination' => [
                'pageSize' => 8,
            ],
            'sort' => [
                'defaultOrder' => ['id' => SORT_DESC],
            ],
        ]);

        return $this->render('index', [
            'category' => $category,
            'dataProvider' => $dataProvider,
        ]);
    }


    public function actionView($id)
    {
        $product = Product::findOne([
            'id' => $id,
            'status' => Product::STATUS_ACTIVE,
        ]);

        if (!$product) {
            throw new NotFoundHttpException('Produkt topilmadi');
        }

        return $this->render('view', [
            'product' => $product,
        ]);
    }

    public function actionSearch()
    {
        $searchModel = new ProductSearch();
        $dataProvider = $searchModel->search(Yii::$app->request->queryParams);

        return $this->render('search', [
            'searchModel' => $searchModel,
            'dataProvider' => $dataProvider,
        ]);
    }

}