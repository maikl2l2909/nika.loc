<?php

use yii\db\Migration;

/**
 * Class m200308_081206_craate_product_table
 */
class m200308_081206_craate_product_table extends Migration
{
    /**
     * {@inheritdoc}
     */
    public function safeUp()
    {
        $this->createTable('{{%product}}', [
            'id' => $this->primaryKey(),
            'user_id' => $this->integer(),
            'url' => $this->string()->notNull(),
            'name' => $this->string()->notNull(),
            'art' => $this->integer(40)->notNull(),
            'sid' => $this->integer(40)->notNull(),
            'price' => $this->float(),
            'total_price' => $this->float(),
            'qty' => $this->integer(10),
            'min_qty' => $this->integer(10),
            'delivery_cost' => $this->float(),
            'result_cost' => $this->float(),
            'photo_path' => $this->string(),
            'status' => $this->smallInteger(),
            'created_at' => $this->integer(),
            'updated_at' => $this->integer(),
        ]);

    }

    /**
     * {@inheritdoc}
     */
    public function safeDown()
    {
        $this->dropTable('{{%product}}');
    }

    /*
    // Use up()/down() to run migration code without a transaction.
    public function up()
    {

    }

    public function down()
    {
        echo "m200308_081206_craate_product_table cannot be reverted.\n";

        return false;
    }
    */
}
