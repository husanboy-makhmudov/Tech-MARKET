<?php

namespace backend\controllers;

use Yii;
use common\models\Category;
use common\models\Product;
use common\models\ProductSearch;
use yii\filters\AccessControl;
use yii\helpers\ArrayHelper;
use yii\web\NotFoundHttpException;
use yii\filters\VerbFilter;
use yii\web\Response;
use yii\web\UploadedFile;

/**
 * ProductController implements the CRUD actions for Product model.
 */
class ProductController extends BaseController
{
    /**
     * @inheritDoc
     */
    public function behaviors()
    {
        return array_merge(
            parent::behaviors(),
            [
                'access' => [
                    'class' => AccessControl::class,
                    'rules' => [
                       [
                           'allow' => true,
                           'roles' => ['admin'],
                       ]
                    ],
                ],
                'verbs' => [
                    'class' => VerbFilter::className(),
                    'actions' => [
                        'delete' => ['POST'],
                    ],
                ],
            ]
        );
    }

    /**
     * Lists all Product models.
     *
     * @return string
     */
    public function actionIndex()
    {
        $searchModel = new ProductSearch();
        $dataProvider = $searchModel->search($this->request->queryParams);
        $dataProvider->pagination->pageSize = 20;

        return $this->render('index', [
            'searchModel' => $searchModel,
            'dataProvider' => $dataProvider,
        ]);
    }

    /**
     * Displays a single Product model.
     * @param int $id
     * @return string
     * @throws NotFoundHttpException if the model cannot be found
     */
    public function actionView($id)
    {
        return $this->render('view', [
            'model' => $this->findModel($id),
        ]);
    }

    /**
     * Creates a new Product model.
     * If creation is successful, the browser will be redirected to the 'view' page.
     * @return string|\yii\web\Response
     */
    public function actionCreate()
    {
        $model = new Product();

        if (Yii::$app->request->isPost) {

            if ($model->load(Yii::$app->request->post())) {

                $model->imageFile = UploadedFile::getInstance($model, 'imageFile');

                if ($model->validate()) {

                    if ($model->imageFile) {

                        $fileName = uniqid() . '.' . $model->imageFile->extension;
                        $uploadPath = Yii::getAlias('@backend/web/uploads/') . $fileName;

                        if ($model->imageFile->saveAs($uploadPath)) {
                            $model->image = $fileName;
                        }
                    }

                    if ($model->save(false)) {
                        return $this->redirect(['index']);
                    }
                }
            }

        } else {
            $model->loadDefaultValues();
        }

        return $this->render('create', [
            'model' => $model,
        ]);
    }

    /**
     * Updates an existing Product model.
     * If update is successful, the browser will be redirected to the 'view' page.
     * @param int $id
     * @return string|\yii\web\Response
     * @throws NotFoundHttpException if the model cannot be found
     */

    public function actionUpdate($id)
    {
        $model = $this->findModel($id);

        $oldImage = $model->image;

        if (Yii::$app->request->isPost && $model->load(Yii::$app->request->post())) {

            $model->imageFile = UploadedFile::getInstance($model, 'imageFile');

            if ($model->validate()) {

                if ($model->imageFile) {

                    $fileName = uniqid() . '.' . $model->imageFile->extension;
                    $uploadPath = Yii::getAlias('@backend/web/uploads/') . $fileName;

                    if ($model->imageFile->saveAs($uploadPath)) {

                        if ($oldImage && file_exists(Yii::getAlias('@backend/web/uploads/') . $oldImage)) {
                            unlink(Yii::getAlias('@backend/web/uploads/') . $oldImage);
                        }

                        $model->image = $fileName;
                    }
                } else {
                    $model->image = $oldImage;
                }

                if ($model->save(false)) {
                    return $this->redirect(['view', 'id' => $model->id]);
                }
            }
        }

        return $this->render('update', [
            'model' => $model,
        ]);
    }


    /**
     * Deletes an existing Product model.
     * If deletion is successful, the browser will be redirected to the 'index' page.
     * @param int $id
     * @return \yii\web\Response
     * @throws NotFoundHttpException if the model cannot be found
     */
    public function actionDelete($id)
    {
        $this->findModel($id)->delete();

        return $this->redirect(['index']);
    }

    /**
     * Finds the Product model based on its primary key value.
     * If the model is not found, a 404 HTTP exception will be thrown.
     * @param int $id
     * @return Product the loaded model
     * @throws NotFoundHttpException if the model cannot be found
     */
    protected function findModel($id)
    {
        if (($model = Product::findOne(['id' => $id])) !== null) {
            return $model;
        }

        throw new NotFoundHttpException('The requested page does not exist.');
    }

    public function actionSubCategories($parent_id)
    {
        \Yii::$app->response->format = Response::FORMAT_JSON;

        $subs = Category::find()
            ->where(['parent_id' => $parent_id, 'status' => 1])
            ->all();

        return ArrayHelper::map($subs, 'id', 'name');
    }
}
