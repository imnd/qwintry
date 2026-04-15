<?php

use yii\db\Schema;
use yii\db\Migration;

class m150204_073814_spec_request_author extends Migration
{
    public function up()
    {
        $this->addColumn('spec_request', 'authorId', 'INT UNSIGNED NULL DEFAULT NULL');
        $this->createIndex('fk_spec_request_author_idx', 'spec_request', 'authorId');
    }

    public function down()
    {
        $this->dropColumn('spec_request', 'authorId');
    }
}
