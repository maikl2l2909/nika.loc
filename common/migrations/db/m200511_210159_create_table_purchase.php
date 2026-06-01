<?php

use yii\db\Migration;

/**
 * Class m200511_210159_create_table_purchase
 */
class m200511_210159_create_table_purchase extends Migration
{
    /**
     * {@inheritdoc}
     */
    public function safeUp()
    {
        $this->createTable('purchase', [
            'id' => $this->primaryKey(),
            'datePurchase' => $this->date(),
            'status' => $this->integer(),
            'created_at' => $this->integer(),
            'updated_at' => $this->integer(),
            'created_by' => $this->integer(),
            'updated_by' => $this->integer(),
        ]);

        $this->createIndex('fk_purchase_purchase_id', 'product', 'purchase_id');
        $this->addForeignKey(
            'fk_purchase_purchase_id',
            'product',
            'purchase_id',
            'purchase',
            'id',
            'SET NULL',
            'cascade');

    }

    /**
     * {@inheritdoc}
     */
    public function safeDown()
    {
        $this->dropTable('purchase');

    }

    /*
    // Use up()/down() to run migration code without a transaction.
    public function up()
    {

    }

    public function down()
    {
        echo "m200511_210159_create_table_purchase cannot be reverted.\n";

        return false;
    }
    */
}
