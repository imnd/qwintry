<?php

use yii\db\Schema;
use yii\db\Migration;

class m160205_142025_remove_invoice_target extends Migration
{
    public function up()
    {
        $this->dropColumn('outgoing', 'invoiceTarget');
    }

    public function down()
    {
        $this->addColumn('outgoing', 'invoiceTarget', 'varchar(100)');

        return true;
    }
}
