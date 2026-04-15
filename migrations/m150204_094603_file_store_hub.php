<?php

use yii\db\Schema;
use yii\db\Migration;

class m150204_094603_file_store_hub extends Migration
{
    public function up()
    {
        $this->addColumn('file', 'store_id', 'INT UNSIGNED NULL DEFAULT NULL');
        $this->addColumn('file', 'hub_id', 'INT UNSIGNED NULL DEFAULT NULL');

        $this->createIndex('fk_file_store_idx', 'file', 'store_id');
        $this->createIndex('fk_file_hub_idx', 'file', 'hub_id');

        $this->addForeignKey(
            'fk_file_store', 'file', 'store_id',
            'store', 'id',
            'NO ACTION', 'NO ACTION'
        );
        $this->addForeignKey(
            'fk_file_hub', 'file', 'hub_id',
            'hub', 'id',
            'NO ACTION', 'NO ACTION'
        );
    }

    public function down()
    {
        echo "m150204_094603_file_store_hub cannot be reverted.\n";

        return false;
    }
}
