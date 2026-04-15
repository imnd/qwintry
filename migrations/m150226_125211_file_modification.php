<?php

use yii\db\Schema;
use yii\db\Migration;

class m150226_125211_file_modification extends Migration
{
    public function up()
    {
        $this->addColumn('file', 'modification', 'INT UNSIGNED NULL DEFAULT 0');
        $this->createIndex('fk_file_modification_idx', 'file', 'modification');
    }

    public function down()
    {
        echo "m150226_125211_file_modification cannot be reverted.\n";

        return false;
    }
}
