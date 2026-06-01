<?php

namespace console\controllers;

use \yii\console\Controller;
use yii\helpers\Console;
use common\models\Product;

class ProductController extends Controller
{
    public function actionRecountPrice() // php yii product/recount-price
    {
        $start = microtime(true);

        $models = Product::find()->all();

        foreach ($models as $model) {

            $output = $model->parsingCurl($model->url);
            preg_match('/window.product = JSON.parse.*/', $output, $match);
            $json = stripslashes(mb_substr($match[0], 29, -3));
            $json = str_replace("u04", "\u04", $json);
            $data = json_decode($json);
            $dataProduct = $data->INITIAL_STATE->product;

            $urlAjax = 'https://www.sima-land.ru/api/v4/item-delivery/' . $dataProduct->data->id . '/?fields=cost,qty,min_qty,date_ekb,delivery_conditions,total,retail_fee_markup,min_date,max_date,item_cost&expand=delivery_conditions,jp_purchase_in_settlement,manager,jp_delivery_markup,payment_types';

            $outputDelivery = json_decode($model->parsingCurl($urlAjax));

            $model->price = $dataProduct->data->price;
            $model->total_price = $model->qty * $model->price;
            $model->min_qty = $dataProduct->data->real_min_qty;
            $model->delivery_cost = $outputDelivery->cost;
            $model->result_cost = $model->resultCost();

            sleep(0.5);

            $model->save();
        }

        Console::output('Время заполнения товаров финальными ценами: ' . round(microtime(true) - $start, 2) . ' сек');
    }

    public function actionAddPurchaseIdInProduct() // php yii product/add-purchase-id-in-product
    {
        $start = microtime(true);

        $products = Product::find()->all();

        foreach ($products as $product) {
            $product->purchase_id = 1;
            $product->save();
        }

        Console::output('Время заполнения товаров финальными ценами: ' . round(microtime(true) - $start, 2) . ' сек');
    }

}
