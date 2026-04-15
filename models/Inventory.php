<?php

namespace app\models;

use Yii;

/**
 * This is the model class for table "inventory".
 *
 * @property string $sku
 * @property string $title
 * @property string $id
 * @property integer $qty
 * @property string $user_id
 * @property string $hub_id
 */
class Inventory extends \yii\db\ActiveRecord
{
    /**
     * @inheritdoc
     */
    public static function tableName()
    {
        return 'inventory';
    }

    /**
     * @inheritdoc
     */
    public function rules()
    {
        return [
            [['quantity', 'user_id', 'hub_id'], 'integer'],
            ['cost', 'number'],
            [['sku'], 'string', 'max' => 200],
            [['title'], 'string', 'max' => 255]
        ];
    }

    /**
     * @inheritdoc
     */
    public function attributeLabels()
    {
        return [
            'sku' => Yii::t('app', 'Sku'),
            'title' => Yii::t('app', 'Title'),
            'id' => Yii::t('app', 'ID'),
            'quantity' => Yii::t('app', 'Qty'),
            'user_id' => Yii::t('app', 'User ID'),
            'hub_id' => Yii::t('app', 'Hub ID'),
        ];
    }

    public function getInventoryChangesDataProvider()
    {
        $q = InventoryChange::find()->where(['inventory_id' => $this->id]);
        return new \yii\data\ActiveDataProvider([
            'query' => $q,
            'pagination' => [
                'pageSize' => 0,
            ],
        ]);
    }
}
