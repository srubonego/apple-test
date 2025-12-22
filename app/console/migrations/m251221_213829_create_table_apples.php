<?php

use yii\db\Migration;

class m251221_213829_create_table_apples extends Migration
{
    public function up()
    {
        $this->createTable('apples', [
            'id' => $this->primaryKey(),
            'color' => "enum('green','red','yellow','rainbow') NOT NULL DEFAULT 'green'",
            'hitpoints' => $this->integer()->notNull()->defaultValue(100),
            'status' => "enum('tree','ground','eaten','ruined') NOT NULL DEFAULT 'tree'",
            'created_at' => $this->integer()->notNull(),
            'dropped_at' => $this->integer()->null()->defaultValue(NULL),
        ]);
    }

    public function down()
    {
        echo "m251221_213829_create_table_apples cannot be reverted.\n";
        $this->dropTable('apples');
        return false;
    }
}
