<?php

use yii\db\Migration;

/**
 * Class m200511_205806_add_column_table_product
 */
class m200511_205806_add_column_table_product extends Migration
{
    /**
     * {@inheritdoc}
     */
    public function safeUp()
    {
        $this->addColumn('product', 'purchase_id', $this->integer()->defaultValue(null));

    }

    /**
     * {@inheritdoc}
     */
    public function safeDown()
    {
        $this->dropColumn('product', 'purchase_id');
    }

}
