<?php

use yii\db\Migration;

/**
 * Handles the creation of table `{{%short_url_log}}`.
 */
class m260218_122601_create_short_url_log_table extends Migration
{
    /**
     * {@inheritdoc}
     */
    public function safeUp()
    {
        $this->createTable('{{%short_url_log}}', [
            'id'           => $this->primaryKey(),
            'short_url_id' => $this->integer()->notNull(),
            'ip'           => $this->string(45)->notNull(),
            'created_at'   => $this->integer()->notNull(),
        ]);
        
        $this->addForeignKey(
            'fk-log-url',
            '{{%short_url_log}}',
            'short_url_id',
            '{{%short_url}}',
            'id',
            'CASCADE'
        );
    }
    
    /**
     * {@inheritdoc}
     */
    public function safeDown()
    {
        $this->dropTable('{{%short_url_log}}');
    }
}
