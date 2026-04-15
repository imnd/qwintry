<?php

namespace app\models\admin;

use Yii;

/**
 * This is the model class for table "pick_item".
 *
 * @property string $id
 * @property string $jobId
 * @property string $relatedId
 * @property string $relatedType
 * @property integer $picked
 * @property string $cell
 */
class PickItem extends \yii\db\ActiveRecord
{
    public $enteredLocation;
    public $enteredPartNumber;

    const SCENARIO_PICK = 'pick';
    const SCENARIO_CREATE = 'create';

    /**
     * @inheritdoc
     */
    public static function tableName()
    {
        return 'pick_item';
    }

    /**
     * @inheritdoc
     */
    public function rules()
    {
        return [
            ['enteredLocation', function ($attr, $params) {
                if ($this->enteredLocation != $this->incoming->location) {
                    $this->addError('enteredLocation', 'Incorrect location!');
                }

                if ($this->enteredPartNumber != $this->incoming->part_number) {
                    $this->addError('enteredPartNumber', 'Incorrect part number!');
                }

            }, 'on' => self::SCENARIO_PICK],

            ['enteredPartNumber', function ($attr, $params) {

                if ($this->enteredPartNumber != $this->incoming->part_number) {
                    $this->addError('enteredPartNumber', 'Incorrect part number!');
                }

            }, 'on' => self::SCENARIO_PICK],


            [['enteredLocation', 'enteredPartNumber', 'cell'], 'required', 'on' => self::SCENARIO_PICK],

            [['jobId'], 'required'],
            [['jobId', 'relatedId', 'picked'], 'integer'],
            [['relatedType'], 'string', 'max' => 105],
            [['cell'], 'safe']
        ];
    }

    /**
     * @inheritdoc
     */
    public function attributeLabels()
    {
        return [
            'id' => Yii::t('app', 'ID'),
            'jobId' => Yii::t('app', 'Job ID'),
            'relatedId' => Yii::t('app', 'Related ID'),
            'relatedType' => Yii::t('app', 'Related Type'),
            'picked' => Yii::t('app', 'Picked'),
            'cell' => Yii::t('app', 'Cell'),
            'enteredLocation' => Yii::t('app', 'Location'),
            'enteredPartNumber' => Yii::t('app', 'Part number'),
        ];
    }

    public function getIncoming()
    {
        return $this->hasOne(\app\models\Incoming::className(), ['id' => 'relatedId']);
    }
}
