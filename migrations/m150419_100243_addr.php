<?php

use yii\db\Schema;
use yii\db\Migration;
use yii\db\Query;

class m150419_100243_addr extends Migration
{
    public function up()
    {
        $this->execute("CREATE TABLE `address` (
        `id` INT NOT NULL AUTO_INCREMENT,
        `method` VARCHAR(50) NULL,
        `type` VARCHAR(45) NULL,
        `firstname` VARCHAR(120) NOT NULL,
        `lastname` VARCHAR(120) NOT NULL,
        `patronymic` VARCHAR(60) NULL,
        `line1` VARCHAR(120) NULL,
        `line2` VARCHAR(120) NULL,
        `zip` VARCHAR(16) NOT NULL,
        `city` VARCHAR(120) NULL,
        `country` VARCHAR(2) NOT NULL,
        `state` VARCHAR(120) NULL,
        `phone` VARCHAR(45) NULL,
        `email` VARCHAR(150) NULL,
        `passportNumber` VARCHAR(45) NULL,
        `passportIssueDate` VARCHAR(45) NULL,
        `passportIssuerInfo` VARCHAR(255) NULL,
        `passportCountry` VARCHAR(2) NULL,
        `storeId` INT(11) UNSIGNED NOT NULL,
        `userId` INT(11) UNSIGNED NOT NULL,
        PRIMARY KEY (`id`)) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_unicode_ci;

        ALTER TABLE `outgoing` ADD COLUMN `addressId` INT(11) UNSIGNED NULL;

        ALTER TABLE `transaction` DROP FOREIGN KEY `FK_transaction_outgoing`;");

        $outgoing = (new Query())->from('outgoing')->all();
        foreach ($outgoing as $out) {
            $this->insert('address', [
                'method' => 'usps',
                'type' => 'outgoing',
                'firstname' => $out['first_name'],
                'lastname' => $out['last_name'],
                'phone' => $out['phone'],
                'email' => $out['mail'],
                'userId' => $out['user_id'],
                'storeId' => $out['store_id'],
                'line1' => $out['addr_line1'],
                'line2' => $out['addr_line2'],
                'zip' => $out['addr_zip'],
                'city' => $out['addr_city'],
                'country' => $out['addr_country'],
                'state' => $out['addr_state'],
            ]);

            $this->update('outgoing', ['addressId' => $this->db->lastInsertId], ['id' => $out['id']]);
        }

        $this->execute("ALTER TABLE `outgoing` 
        DROP COLUMN `patronymic_rus`,
        DROP COLUMN `last_name_rus`,
        DROP COLUMN `first_name_rus`,
        DROP COLUMN `last_name`,
        DROP COLUMN `first_name`,
        DROP COLUMN `mail`,
        DROP COLUMN `phone`,
        DROP COLUMN `addr_country`,
        DROP COLUMN `addr_zip`,
        DROP COLUMN `addr_state`,
        DROP COLUMN `addr_city`,
        DROP COLUMN `addr_line2`,
        DROP COLUMN `addr_line1`;

        ALTER TABLE `outgoing` ADD COLUMN `baseInvoiceId` INT(11) UNSIGNED NULL AFTER `addressId`;");

        /* move that to later migrations
         ALTER TABLE `outgoing`
                    DROP COLUMN `invoice_consolidation`,
                    DROP COLUMN `invoice_spec_requests`,
                    DROP COLUMN `invoice_storage`,
                    DROP COLUMN `invoice_security_tape`,
                    DROP COLUMN `invoice_materials`,
                    DROP COLUMN `invoice_create_time`,
                    DROP COLUMN `invoice_total`,
                    DROP COLUMN `invoice_other`,
                    DROP COLUMN `invoice_insurance`,
                    DROP COLUMN `invoice_shipping`,
                    DROP COLUMN `invoice_packing`;
                ALTER TABLE `outgoing`
                    ADD COLUMN `baseInvoiceId` INT(11) UNSIGNED NULL AFTER `addressId`;
                    */
    }

    public function down()
    {
        echo "m150419_100243_addr cannot be reverted.\n";

        return false;
    }
}
