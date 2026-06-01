<?php

namespace common\models;

use Yii;
use yii\behaviors\TimestampBehavior;

/**
 * This is the model class for table "product".
 *
 * @property int $id
 * @property int $user_id
 * @property string $url
 * @property string $name
 * @property int $art
 * @property double $price
 * @property string $total_price
 * @property int $qty
 * @property int $min_qty
 * @property int $delivery_cost
 * @property string $photo_path
 * @property int $status
 * @property int $created_at
 * @property int $updated_at
 */
class Product extends \yii\db\ActiveRecord
{
    const NOT_PROCESSED = 0;
    const ORDER = 1;
    const NOT_ASSEMBLED = 2;
    const BOOKED = 3;
    const ARRIVED = 4;

    public static $sum;
    public static $rate = 0.037;
    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return 'product';
    }

    public static function statuses()
    {
        return [
            self::NOT_PROCESSED     => 'Добавлен',
            self::ORDER             => 'Заказан',
            self::NOT_ASSEMBLED     => 'Не собран',
            self::BOOKED            => 'Забронирован',
            self::ARRIVED           => 'Прибыл'
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['user_id', 'art', 'qty', 'min_qty', 'status', 'created_at', 'updated_at', 'purchase_id'], 'integer'],
            [['url', 'name', 'art', 'idAjax'], 'required'],
            [['price', 'delivery_cost', 'result_cost'], 'number'],
            [['url', 'name', 'photo_path'], 'string', 'max' => 255],
            [['total_price'], 'double'],
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function attributeLabels()
    {
        return [
            'id' => 'ID',
            'user_id' => 'User ID',
            'url' => 'Ссылка',
            'name' => 'Имя',
            'art' => 'Артикул',
            'idAjax' => 'idAjax',
            'result_cost' => 'Конечная цена',
            'price' => 'Цена',
            'total_price' => 'Total Price',
            'qty' => 'Кол-во',
            'min_qty' => 'Мин. кол-во заказа',
            'delivery_cost' => 'Стоимость доставки',
            'photo_path' => 'Photo Path',
            'status' => 'Статус',
            'created_at' => 'Created At',
            'updated_at' => 'Updated At',
            'purchase_id' => 'Закупка'
        ];
    }

    public function behaviors()
    {
        return [
          TimestampBehavior::class,
        ];
    }

    /**
     * {@inheritdoc}
     * @return ProductQuery the active query used by this AR class.
     */
    public static function find()
    {
        return new ProductQuery(get_called_class());
    }

    public function resultCost()
    {
        if($this->qty >= $this->min_qty){
            $resultPrice = ($this->price  * $this->qty + $this->delivery_cost) * self::$rate;

        } else {
            $resultPrice = ($this->price * $this->qty + ($this->delivery_cost / $this->min_qty) * $this->qty) * self::$rate;
        }
        return $resultPrice;
    }

    public function parsingCurl($url)
    {
        // 1. инициализация
        $ch = curl_init();

        // 2. указываем параметры, включая url
        curl_setopt($ch, CURLOPT_URL, $url);
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, 1);

        // 2.2 установка cookie
        curl_setopt($ch, CURLOPT_COOKIE, "country=4d6b9d656a054ffb481aaedf91787628287fd4b12d43dbbb9550594777242a04a%3A2%3A%7Bi%3A0%3Bs%3A7%3A%22country%22%3Bi%3A1%3Bs%3A2%3A%22BY%22%3B%7D;city_id=a308add5ccfce683a5d4754c9dfe61793308aab812e151521663f8c7f178f73ca%3A2%3A%7Bi%3A0%3Bs%3A7%3A%22city_id%22%3Bi%3A1%3Bi%3A27171628%3B%7D");

        curl_setopt($ch, CURLOPT_HEADER, 0);

        // 3. получаем HTML в качестве результата
        $output = curl_exec($ch);

        // 4. закрываем соединение
        curl_close($ch);

        return $output;
    }

    /**
     * @param data
     * возращает нужные данные товара для сохранения
     */
    public function getDataProduct($url)
    {
        $output = $this->parsingCurl($url);

        $page = new Robot();
        $photoPath = $page->getPageAttr($url, '._2cr-z', 'src', 0);

        preg_match('/window.product = JSON.parse.*/', $output, $match);
        $json = stripslashes(mb_substr($match[0], 29, -3));
        $json = str_replace("u04", "\u04", $json);
        $data = json_decode($json);
        $dataProduct = $data->INITIAL_STATE->product;

        $urlAjax = 'https://www.sima-land.ru/api/v4/item-delivery/' . $dataProduct->data->id . '/?fields=cost,qty,min_qty,date_ekb,delivery_conditions,total,retail_fee_markup,min_date,max_date,item_cost&expand=delivery_conditions,jp_purchase_in_settlement,manager,jp_delivery_markup,payment_types';

        $outputDelivery = json_decode($this->parsingCurl($urlAjax));
        $outputDelivery->photo_path = $photoPath;
        $outputDelivery->dataProduct = $dataProduct;

        return $outputDelivery;
    }

    public static function getAmountPriceForUser($userId)
    {
        $purchaseLast = Purchase::find()->orderBy(['id' => SORT_DESC])->one();
        $product = Product::find()->andWhere(['user_id' => $userId])
            ->andWhere(['purchase_id' => $purchaseLast->id])
            ->all();
        $sumPriceProduct = 0;
        foreach ($product as $item) {
            $sumPriceProduct += $item->resultCost();
        }
        return $sumPriceProduct;
    }

    public function getUser()
    {
        return $this->hasOne(User::class, ['id' => 'user_id']);
    }
}
