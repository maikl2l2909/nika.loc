<?php

namespace backend\controllers;

use common\models\Purchase;
use common\models\Robot;
use Yii;
use common\models\Product;
use backend\models\ProductSearch;
use yii\web\Controller;
use yii\web\NotFoundHttpException;
use yii\filters\VerbFilter;

/**
 * ProductController implements the CRUD actions for Product model.
 */
class ProductController extends Controller
{

    /** @inheritdoc */
    public function behaviors()
    {
        return [
            'verbs' => [
                'class' => VerbFilter::class,
                'actions' => [
                    'delete' => ['post'],
                    'update-status-change' => ['post'],
                ],
            ],
        ];
    }

    public function actionUserProduct($userId)
    {
        $purchaseLast = Purchase::find()->orderBy([ 'id' =>SORT_DESC])->one();

        $searchModel = new ProductSearch();
        $dataProvider = $searchModel->search(Yii::$app->request->queryParams);
        $dataProvider->query->andWhere(['user_id' => $userId]);
        $dataProvider->query->andWhere(['purchase_id' => $purchaseLast->id]);
        $dataProvider->pagination->pageSize = 50;
        $modelForSave = new Product();

        if ($modelForSave->load(Yii::$app->request->post())) {

            if(substr($modelForSave->url, 8,1) == 'm') {
                $modelForSave->url = str_replace('m.', 'www.', $modelForSave->url);
            }

            $outputDelivery = $modelForSave->getDataProduct($modelForSave->url);

            $modelForSave->user_id = $userId;
            $modelForSave->name = $outputDelivery->dataProduct->data->name;
            $modelForSave->art = $outputDelivery->dataProduct->data->sid;
            $modelForSave->idAjax = $outputDelivery->dataProduct->data->id;
            $modelForSave->price = $outputDelivery->dataProduct->data->price;
            $modelForSave->total_price = $modelForSave->qty * $modelForSave->price;
            $modelForSave->min_qty = $outputDelivery->dataProduct->data->real_min_qty;
            $modelForSave->delivery_cost = $outputDelivery->cost;
            $modelForSave->result_cost = $modelForSave->resultCost();
            $modelForSave->photo_path = $outputDelivery->photo_path;
            $modelForSave->status = ($modelForSave->min_qty <= $modelForSave->qty) ? Product::NOT_PROCESSED : Product::NOT_ASSEMBLED;
            $modelForSave->purchase_id = $purchaseLast->id;

            $modelForSave->save();

            return $this->redirect(['/product/user-product', 'userId' => $userId]);
        }

        $sumPriceProduct = Product::getAmountPriceForUser($userId);

        return $this->render('/product/user-product', [
            'modelForSave' => $modelForSave,
            'searchModel' => $searchModel,
            'dataProvider' => $dataProvider,
            'sumPriceProduct' => $sumPriceProduct,
        ]);
    }

    /**
     * Lists all Product models.
     * @return mixed
     */
    public function actionIndex()
    {
        $purchaseLast = Purchase::find()->orderBy(['id' => SORT_DESC])->one();
        $searchModel = new \backend\models\ProductSearch();
        $dataProvider = $searchModel->search(Yii::$app->request->queryParams);
        $dataProvider->query->andWhere(['purchase_id' => $purchaseLast->id]);

        return $this->render('index', [
            'searchModel' => $searchModel,
            'dataProvider' => $dataProvider,
        ]);
    }

    /**
     * Displays a single Product model.
     * @param integer $id
     * @return mixed
     */
    public function actionView($id)
    {
        return $this->render('view', [
            'model' => $this->findModel($id),
        ]);
    }

    public function actionViewProducts($purchase)
    {
        $searchModel = new ProductSearch();
        $dataProvider = $searchModel->search(Yii::$app->request->queryParams);
        $dataProvider->query->andWhere(['purchase_id' => 1]);

        return $this->render('view-products', [
            'searchModel' => $searchModel,
            'dataProvider' => $dataProvider
        ]);
    }

    public function actionIndexs()
    {
        $model = Product::findAll();

        _end($model);

        return $this->render('index-all', [

        ]);
    }

    /**
     * Creates a new Product model.
     * If creation is successful, the browser will be redirected to the 'view' page.
     * @return mixed
     */
    public function actionCreate()
    {
        $model = new Product();

        if ($model->load(Yii::$app->request->post()) && $model->save()) {
            return $this->redirect(['view', 'id' => $model->id]);
        }
        return $this->render('create', [
            'model' => $model,
        ]);
    }

    /**
     * Updates an existing Product model.
     * If update is successful, the browser will be redirected to the 'view' page.
     * @param integer $id
     * @return mixed
     */
    public function actionUpdate($id)
    {
        $model = $this->findModel($id);

        if ($model->load(Yii::$app->request->post()) && $model->save()) {
            return $this->redirect(['view', 'id' => $model->id]);
        }
        return $this->render('update', [
            'model' => $model,
        ]);
    }

    /**
     * Deletes an existing Product model.
     * If deletion is successful, the browser will be redirected to the 'index' page.
     * @param integer $id
     * @return mixed
     */
    public function actionDelete($id)
    {
        $this->findModel($id)->delete();

        return $this->redirect(Yii::$app->request->referrer ?: Yii::$app->homeUrl);
    }

    /**
     * Finds the Product model based on its primary key value.
     * If the model is not found, a 404 HTTP exception will be thrown.
     * @param integer $id
     * @return Product the loaded model
     * @throws NotFoundHttpException if the model cannot be found
     */
    protected function findModel($id)
    {
        if (($model = Product::findOne($id)) !== null) {
            return $model;
        }
        throw new NotFoundHttpException('The requested page does not exist.');
    }

    public function actionUpdateStatus($id)
    {
        $model = $this->findModel($id);
        $model->status = Product::BOOKED;
        $model->save();
        $this->redirect(['/product/index']);
    }

    public function actionUpdateStatusChange()
    {
        $id = Yii::$app->request->post('id');
        $value = Yii::$app->request->post('value');

        $model = Product::findOne($id);

        $model->updateAttributes(['status' => $value]);
    }

}
