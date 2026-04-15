<?php

use yii\db\Schema;
use yii\db\Migration;

class m150204_074910_add_spec_request_store_hub extends Migration
{
    public function up()
    {
        $this->addColumn('spec_request', 'store_id', 'INT UNSIGNED NULL DEFAULT NULL');
        $this->addColumn('spec_request', 'hub_id', 'INT UNSIGNED NULL DEFAULT NULL');

        $this->createIndex('fk_spec_request_store_idx', 'spec_request', 'store_id');
        $this->createIndex('fk_spec_request_hub_idx', 'spec_request', 'hub_id');

        $this->addForeignKey(
            'fk_spec_request_store', 'spec_request', 'store_id',
            'store', 'id',
            'NO ACTION', 'NO ACTION'
        );
        $this->addForeignKey(
            'fk_spec_request_hub', 'spec_request', 'hub_id',
            'hub', 'id',
            'NO ACTION', 'NO ACTION'
        );
    }

    public function down()
    {
        echo "m150204_074910_add_spec_request_store_hub cannot be reverted.\n";

        return false;
    }
}
