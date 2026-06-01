<?php

use yii\db\Migration;

/**
 * Handles the creation of table `{{%rate}}`.
 */
class m201125_201131_create_rate_table extends Migration
{
    /**
     * {@inheritdoc}
     */
    public function safeUp()
    {
        $this->createTable('{{%rate}}', [
            'id' => $this->primaryKey(),
            'rate' => $this->float()->defaultValue(0.0375),
            'created_at' => $this->integer(),
            'updated_at' => $this->integer()
        ]);

        Yii::$app->db->createCommand()->insert('rate', [
            'rate' => 0.0375,
            'created_at' => time(),
            'updated_at' => time()
        ])->execute();
    }

    /**
     * {@inheritdoc}
     */
    public function safeDown()
    {
        $this->dropTable('{{%rate}}');
    }
}
