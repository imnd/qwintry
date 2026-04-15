<?php

use yii\db\Schema;
use yii\db\Migration;

class m150116_022511_invoice_materials extends Migration
{
    public function up()
    {
        $this->execute("ALTER TABLE `outgoing` ADD COLUMN `invoice_materials` DECIMAL(5,2) NULL AFTER `invoice_packing`, ADD COLUMN `shipping_cost` DECIMAL(5,2) NULL;");

        $this->execute("ALTER TABLE `outgoing` ADD COLUMN `dimensions` VARCHAR(100) NULL AFTER `shipping_cost`;");
        $this->execute("ALTER TABLE `outgoing` ADD COLUMN `invoice_security_tape` DECIMAL(5,2) NULL AFTER `invoice_insurance`;");
        $this->execute("ALTER TABLE `outgoing` ADD COLUMN `invoice_storage` DECIMAL(5,2) NULL AFTER `invoice_insurance`;");
        $this->execute("ALTER TABLE `outgoing` ADD COLUMN `invoice_spec_requests` DECIMAL(5,2) NULL AFTER `invoice_insurance`;");
        $this->execute("ALTER TABLE `outgoing` ADD COLUMN `invoice_consolidation` DECIMAL(5,2) NULL AFTER `invoice_insurance`;");
        $this->execute("ALTER TABLE `outgoing` ADD COLUMN `shipping_retail_cost` DECIMAL(5,2) NULL AFTER `invoice_consolidation`,
        CHANGE `shipping_cost` `shipping_internal_cost` DECIMAL(5,2) NULL ;");

        $this->execute("ALTER TABLE `outgoing` ADD COLUMN `items_value` DECIMAL(5,2) NULL; ");
    }

    public function down()
    {
        echo "m150116_022511_invoice_materials cannot be reverted.\n";

        return false;
    }
}
