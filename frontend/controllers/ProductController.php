<?php

namespace frontend\controllers;

use common\models\Purchase;
use common\models\Robot;
use Yii;
use common\models\Product;
use common\models\ProductSearch;
use yii\web\Controller;
use yii\web\NotFoundHttpException;
use yii\filters\VerbFilter;

/**
 * ProductController implements the CRUD actions for Product model.
 */
class ProductController extends Controller
{
    /**
     * {@inheritdoc}
     */
    public function behaviors()
    {
        return [
            'verbs' => [
                'class' => VerbFilter::className(),
                'actions' => [
                    'delete' => ['POST'],
                ],
            ],
        ];
    }

    /**
     * Lists all Product models.
     * @return mixed
     */
    public function actionIndex($user)
    {
        $purchaseLast = Purchase::find()->orderBy(['id' => SORT_DESC])->one();
        $searchModel = new ProductSearch();
        $dataProvider = $searchModel->search(Yii::$app->request->queryParams);
        $dataProvider->query->andWhere(['user_id' => $user]);
        $dataProvider->query->andWhere(['purchase_id' => $purchaseLast->id]);

        // сумма для товара
        $sumPriceProduct = Product::getAmountPriceForUser($user);

        return $this->render('index', [
            'searchModel' => $searchModel,
            'dataProvider' => $dataProvider,
            'sumPriceProduct' => $sumPriceProduct
        ]);
    }

    /**
     * Displays a single Product model.
     * @param integer $id
     * @return mixed
     * @throws NotFoundHttpException if the model cannot be found
     */
    public function actionView($id)
    {
        return $this->render('view', [
            'model' => $this->findModel($id),
        ]);
    }

    public function actionCopy($id) {

        if(Yii::$app->user->isGuest) {
            return $this->redirect(['/user/sign-in/login']);
        }
        $product = Product::findOne($id);

        $purchaseLast = Purchase::find()->orderBy(['id' => SORT_DESC])->one();

        if($purchaseLast->status == Purchase::CLOSED_STATUS) { // если нет открытых закупок
            Yii::$app->getSession()->setFlash('change-alert', [
                'body' => 'Товар <b>не добавлен</b>, так как нет открытых закупок. Свяжитесь с администраторм',
                'options' => ['class' => 'alert-success']
            ] );
            return $this->redirect('/product/create');
        }

        $newProduct = clone $product;

        $newProduct->isNewRecord = true;
        $newProduct->id          = NULL;
        $newProduct->user_id     = Yii::$app->getUser()->id;
        $newProduct->qty         = 1;
        $newProduct->purchase_id = $purchaseLast->id;

        if($newProduct->load(Yii::$app->request->post())) {
            $newProduct->save();

            return $this->redirect(['product/create']);
        }


        $productClient = Product::find()
            ->where(['user_id' => Yii::$app->user->id])
            ->orderBy(['id' => SORT_DESC]);

        return $this->render('create', [
            'model' => $newProduct,
            'productClient' => $productClient,
        ]);
    }

    /**
     * Creates a new Product model.
     * If creation is successful, the browser will be redirected to the 'view' page.
     * @return mixed
     */
    public function actionCreate()
    {
        if (Yii::$app->user->isGuest) {
            return $this->redirect('/user/sign-in/login');
        }
        $model = new Product();

        $purchaseLast = Purchase::find()->orderBy(['id' => SORT_DESC])->one();

        if ($model->load(Yii::$app->request->post())) {

            if($purchaseLast->status == Purchase::CLOSED_STATUS) {
                Yii::$app->getSession()->setFlash('change-alert', [
                    'body' => 'Товар <b>не добавлен</b>, так как нет открытых закупок. Свяжитесь с администраторм',
                    'options' => ['class' => 'alert-success']
                ] );
                return $this->redirect('/product/create');
            }

            if(substr($model->url, 8,1) == 'm') {
                $model->url = str_replace('m.', 'www.', $model->url);
            }

            $outputDelivery = $model->getDataProduct($model->url);

            $model->user_id = Yii::$app->user->id;
            $model->name = $outputDelivery->dataProduct->data->name;
            $model->art = $outputDelivery->dataProduct->data->sid;
            $model->idAjax = $outputDelivery->dataProduct->data->id;
            $model->price = $outputDelivery->dataProduct->data->price;
            $model->total_price = $model->qty * $model->price;
            $model->min_qty = $outputDelivery->dataProduct->data->real_min_qty;
            $model->delivery_cost = $outputDelivery->cost;
            $model->result_cost = $model->resultCost();
            $model->photo_path = $outputDelivery->photo_path;
            $model->status = ($model->min_qty <= $model->qty) ? Product::NOT_PROCESSED : Product::NOT_ASSEMBLED;
            $model->purchase_id = $purchaseLast->id;

            $model->save();

            $this->redirect('/product/create');
        }

        $productClient = Product::find()
            ->where(['user_id' => Yii::$app->user->id])
            ->andWhere(['purchase_id' => $purchaseLast->id])
            ->orderBy(['id' => SORT_DESC]);

        return $this->render('create', [
            'model' => $model,
            'productClient' => $productClient,
        ]);
    }

    /**
     * Updates an existing Product model.
     * If update is successful, the browser will be redirected to the 'view' page.
     * @param integer $id
     * @return mixed
     * @throws NotFoundHttpException if the model cannot be found
     */
    public function actionUpdate($id)
    {
        $model = $this->findModel($id);

        if($model->status == Product::BOOKED) {
            Yii::$app->getSession()->setFlash('change-alert', [
                'body' => 'Товар <b>забронирован</b>, он не может быть изменен',
                'options' => ['class' => 'alert-success']
            ] );
            return $this->redirect('/product/create');
        }

        if ($model->load(Yii::$app->request->post())) {
            $model->status = ($model->min_qty <= $model->qty) ? Product::NOT_PROCESSED : Product::NOT_ASSEMBLED;
            $model->result_cost = $model->resultCost();
            $model->save();
            return $this->redirect('create');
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
     * @throws NotFoundHttpException if the model cannot be found
     */
    public function actionDelete($id)
    {
        $model = $this->findModel($id);

        if($model->status == Product::NOT_PROCESSED || $model->status == Product::NOT_ASSEMBLED) {
            $model->delete();
            return $this->redirect(['create']);
        }
        Yii::$app->getSession()->setFlash('change-alert', [
            'body' => 'Товар <b>обработан</b>, он не может быть удален',
            'options' => ['class' => 'alert-success']
        ] );
        return $this->redirect('/product/create');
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
}
