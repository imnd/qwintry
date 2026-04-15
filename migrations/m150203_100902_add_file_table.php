<?php

use yii\db\Schema;
use yii\db\Migration;

class m150203_100902_add_file_table extends Migration
{
    public function up()
    {
        $sql = 'CREATE TABLE `file` (
            `id` int(11) NOT NULL AUTO_INCREMENT,
            `filepath` varchar(255) NOT NULL,
            `extension` varchar(3) DEFAULT NULL,
            `role` varchar(100) DEFAULT NULL,
            `relatedId` int(11) unsigned DEFAULT NULL,
            `note` varchar(255) DEFAULT NULL,
            `storage` varchar(100) DEFAULT NULL,
            `create_time` int(11) unsigned NOT NULL,
            `update_time` int(11) unsigned NOT NULL,
            PRIMARY KEY (`id`),
            KEY `fk_file_related_idx` (`relatedId`),
            KEY `fk_file_related_role_idx` (`relatedId`,`role`)
          ) ENGINE=InnoDB';
        $this->execute($sql);
    }

    public function down()
    {
        $this->dropTable('file');
    }
}
