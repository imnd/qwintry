<?php
namespace app\models;

class UserQuery extends \yii\db\ActiveQuery
{
    public function init()
    {
        $modelClass = $this->modelClass;
        $tableName = $modelClass::tableName();
        $this->andWhere(["$tableName.status" => User::STATUS_ACTIVE]);

        parent::init();
    }
}