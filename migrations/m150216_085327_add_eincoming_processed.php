<?php

use yii\db\Schema;
use yii\db\Migration;

class m150216_085327_add_eincoming_processed extends Migration
{
    public function up()
    {
        $this->addColumn('expected_incoming', 'processed', 'TINYINT(1) UNSIGNED NOT NULL DEFAULT 0');
    }

    public function down()
    {
        echo "m150216_085327_add_eincoming_processed cannot be reverted.\n";

        return false;
    }
}
