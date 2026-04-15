<?php

use yii\db\Schema;
use yii\db\Migration;

class m150517_181137_user_api_key extends Migration
{
    public function up()
    {
        $sql = 'ALTER TABLE `user` ADD COLUMN `api_key` VARCHAR(32) NULL AFTER `auth_key`;
        UPDATE `user` set api_key=md5(email);
        ALTER TABLE `user` ADD INDEX `api_key` (`api_key` ASC);';
        $this->execute($sql);
    }

    public function down()
    {
        echo "m150517_181137_user_api_key cannot be reverted.\n";

        return false;
    }
}
