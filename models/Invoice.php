<?php

namespace app\models;

use Yii;
use yii\db\ActiveRecord;

/**
 * This is the model class for table "invoice".
 *
 * @property string $id
 * @property string $type
 * @property string $createTime
 * @property string $updateTime
 * @property string $shipping
 * @property string $packing
 * @property string $materials
 * @property string $consolidation
 * @property string $specRequests
 * @property string $securityTape
 * @property string $insurance
 * @property string $storage
 * @property string $other
 * @property string $total
 * @property string $dimensions
 * @property string $weight
 * @property string $operatorId
 * @property string $outgoingId
 */
class Invoice extends \yii\db\ActiveRecord
{
    public function behaviors()
    {
        return [
            'timestamp' => [
                'class' => 'yii\behaviors\TimestampBehavior',
                'attributes' => [
                    ActiveRecord::EVENT_BEFORE_INSERT => ['createTime', 'updateTime'],
                    ActiveRecord::EVENT_BEFORE_UPDATE => 'createTime',
                ],
            ],
        ];
    }

    /**
     * @inheritdoc
     */
    public static function tableName()
    {
        return 'invoice';
    }

    /**
     * @inheritdoc
     */
    public function rules()
    {
        return [
            [['createTime', 'updateTime', 'operatorId', 'outgoingId'], 'integer'],
            [['shipping', 'packing', 'materials', 'consolidation', 'specRequests', 'securityTape', 'insurance', 'storage', 'other', 'total', 'weight'], 'number'],
            [['dimensions'], 'string', 'max' => 50]
        ];
    }

    /**
     * @inheritdoc
     */
    public function attributeLabels()
    {
        return [
            'id' => Yii::t('app', 'ID'),
            'createTime' => Yii::t('app', 'Create Time'),
            'updateTime' => Yii::t('app', 'Update Time'),
            'shipping' => Yii::t('app', 'Shipping'),
            'packing' => Yii::t('app', 'Packing'),
            'materials' => Yii::t('app', 'Materials'),
            'consolidation' => Yii::t('app', 'Consolidation'),
            'specRequests' => Yii::t('app', 'Spec Requests'),
            'securityTape' => Yii::t('app', 'Security Tape'),
            'insurance' => Yii::t('app', 'Insurance'),
            'storage' => Yii::t('app', 'Storage'),
            'other' => Yii::t('app', 'Other'),
            'total' => Yii::t('app', 'Total'),
            'dimensions' => Yii::t('app', 'Dimensions'),
            'weight' => Yii::t('app', 'Weight'),
            'operatorId' => Yii::t('app', 'Operator ID'),
            'outgoingId' => Yii::t('app', 'Outgoing ID'),
        ];
    }
}
