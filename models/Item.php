<?php

namespace app\models;

use Yii;
use app\models\Logistics;

/**
 * This is the model class for table "item".
 *
 * @property int $id
 * @property string $parent_type
 * @property int $parent_id
 * @property string $descr
 * @property string $descr_ru
 * @property double $line_value
 * @property double $line_weight
 * @property string $url
 * @property integer $qty
 */
class Item extends \yii\db\ActiveRecord
{
    /**
     * @inheritdoc
     */
    public static function tableName()
    {
        return 'item';
    }

    /**
     * @inheritdoc
     */
    public function rules()
    {
        return [
            ['quantity', 'integer'],
            [['quantity', 'totalValue'], 'required', 'when' => function($model) {
                return !empty($model->descr);
            }],
            [['totalValue', 'totalWeight'], 'number'],
            [['descrLocal'], 'required', 'when' => function($model) {
                return ($model->getDeclMethod() == Logistics::CARRIER_QWAIR);
            }],
            [['descr'], 'string', 'max' => 50, 'when' => function($model) {
                return ($model->getDeclMethod() !== Logistics::CARRIER_QWAIR);
            }],
            [['descrLocal', 'url', 'descr'], 'string', 'max' => 255],
        ];
    }

    /**
     * Get value of parent field "carrier"
     * @return string
     */
    public function getDeclCarrier()
    {
        if (
               !empty($owner = $this->getDeclaration())
            && property_exists($owner, 'carrier')
        )
            return $owner->carrier;
    }

    public function getDeclaration()
    {
        return Declaration::findOne(['id' => $this->declId]);
    }

    /**
     * @param array ownerIds
     * @param string $ownerType
     * @return array
     */
    public static function getDeclStatuses($ownerIds, $ownerType)
    {
        return (new \yii\db\Query)
            ->from('item')
            ->leftJoin('declaration', 'item.declId=declaration.id')
            ->where([
                'ownerId' => $ownerIds,
                'ownerType' => $ownerType,
            ])
            ->groupBy('declaration.ownerId')
            ->select('COUNT(*) as cnt, SUM(totalValue) as totalValue, ownerId')
            ->indexBy('ownerId')
            ->all();
    }

    /**
     * @inheritdoc
     */
    public function attributeLabels()
    {
        return [
            'id' => Yii::t('app', 'ID'),
            'descr' => Yii::t('app', 'Description'),
            'descrLocal' => Yii::t('app', 'Description Local'),
            'totalValue' => Yii::t('app', 'Value'),
            'totalWeight' => Yii::t('app', 'Weight'),
            'url' => Yii::t('app', 'Url'),
            'quantity' => Yii::t('app', 'Quantity'),
            'owner' => Yii::t('app', 'Object-owner'),
            'ownerType' => Yii::t('app', 'Object-owner type'),
        ];
    }
}
