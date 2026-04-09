<?php

use yii\db\Migration;

/**
 * Handles the creation of table `{{%short_url}}`.
 */
class m260218_121204_create_short_url_table extends Migration
{
    /**
     * {@inheritdoc}
     */
    public function safeUp()
    {
        $this->createTable('{{%short_url}}', [
            'id'           => $this->primaryKey(),
            'original_url' => $this->text()->notNull(),
            'short_code'   => $this->string(10)->notNull()->unique(),
            'click_count'  => $this->integer()->defaultValue(0),
            'created_at'   => $this->integer()->notNull(),
        ]);
    }
    
    /**
     * {@inheritdoc}
     */
    public function safeDown()
    {
        $this->dropTable('{{%short_url}}');
    }
}
