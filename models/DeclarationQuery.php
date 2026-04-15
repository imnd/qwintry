<?php

namespace app\models;

/**
 * This is the ActiveQuery class for [[Declaration]].
 *
 * @see Declaration
 */
class DeclarationQuery extends \yii\db\ActiveQuery
{
    /*public function active()
    {
        $this->andWhere('[[status]]=1');
        return $this;
    }*/

    /**
     * @inheritdoc
     * @return Declaration[]|array
     */
    public function all($db = null)
    {
        return parent::all($db);
    }

    /**
     * @inheritdoc
     * @return Declaration|array|null
     */
    public function one($db = null)
    {
        return parent::one($db);
    }
}