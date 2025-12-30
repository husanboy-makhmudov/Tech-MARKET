<?php

namespace frontend\controllers;

use common\models\Category;
use yii\web\Controller;
use yii\web\NotFoundHttpException;

class CategoryController extends Controller
{
    public function actionView($id)
    {
        $category = Category::findOne([
            'id' => $id,
            'status' => Category::STATUS_ACTIVE,
        ]);

        if (!$category) {
            throw new NotFoundHttpException('Kategoriya kelmayapti');
        }


        return $this->render('view', [
            'category' => $category,
            'children' => $category->children,
        ]);

    }
}