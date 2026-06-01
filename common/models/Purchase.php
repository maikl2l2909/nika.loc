<?php

namespace common\models;

use Yii;
use yii\behaviors\BlameableBehavior;
use yii\behaviors\TimestampBehavior;

/**
 * This is the model class for table "purchase".
 *
 * @property int $id
 * @property int|null $datePurchase
 * @property int|null $created_at
 * @property int|null $updated_at
 * @property int|null $created_by
 * @property int|null $updated_by
 *
 * @property Product[] $products
 */
class Purchase extends \yii\db\ActiveRecord
{
    const OPEN_STATUS = 1;
    const CLOSED_STATUS = 2;

    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return 'purchase';
    }

    public function behaviors()
    {
        return [
          TimestampBehavior::class,
          BlameableBehavior::class,
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['status', 'created_at', 'updated_at', 'created_by', 'updated_by'], 'integer'],
            [['datePurchase'], 'safe'],
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function attributeLabels()
    {
        return [
            'id' => 'ID',
            'datePurchase' => 'Дата закупки',
            'status' => 'Статуз закупки',
            'created_at' => 'Created At',
            'updated_at' => 'Updated At',
            'created_by' => 'Created By',
            'updated_by' => 'Updated By',
        ];
    }

    /**
     * Gets query for [[Products]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getProducts()
    {
        return $this->hasMany(Product::className(), ['purchase_id' => 'id']);
    }

    public static function getStatusList()
    {
        return [
            self::OPEN_STATUS => 'Открыта',
            self::CLOSED_STATUS => 'Зактыта',
        ];
    }

    public static function getPurchaseLast()
    {
        return Purchase::find()->orderBy(['id' => SORT_DESC])->one();
    }

}
