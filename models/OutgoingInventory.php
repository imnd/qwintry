<?php

namespace app\models;

use Yii;

/**
 * This is the model class for table "outgoing_inventory".
 *
 * @property string $outgoing_id
 * @property string $id
 * @property integer $qty
 * @property string $inventory_id
 */
class OutgoingInventory extends \yii\db\ActiveRecord
{
    /**
     * @inheritdoc
     */
    public static function tableName()
    {
        return 'outgoing_inventory';
    }

    /**
     * @inheritdoc
     */
    public function rules()
    {
        return [
            [['outgoing_id', 'quantity', 'inventory_id'], 'required'],
            [['outgoing_id', 'quantity', 'inventory_id'], 'integer']
        ];
    }

    /**
     * @inheritdoc
     */
    public function attributeLabels()
    {
        return [
            'outgoing_id' => Yii::t('app', 'Outgoing ID'),
            'id' => Yii::t('app', 'ID'),
            'quantity' => Yii::t('app', 'Qty'),
            'inventory_id' => Yii::t('app', 'Inventory ID'),
        ];
    }


    /**
     * @return \yii\db\ActiveQuery
     */
    public function getInventoryItem()
    {
        return $this->hasOne(Inventory::className(), ['id' => 'inventory_id']);
    }

    // all updates are handled in Outgoing for now
    public function afterDelete()
    {
        $change = new InventoryChange;
        $change->note = 'Delete from order: #' . $this->outgoing_id;
        $change->qty_change = $this->quantity;
        $change->inventory_id = $this->inventory_id;
        $change->user_id = Yii::$app->user->id;
        $change->outgoing_id = $this->outgoing_id;
        $change->save();

        return parent::afterDelete();
    }
}
