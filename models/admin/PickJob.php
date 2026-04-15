<?php

namespace app\models\admin;

use Yii;
use yii\db\ActiveRecord;
use app\models\admin\PickItem;
use app\models\Incoming;
use app\models\Outgoing;
use app\models\User;

/**
 * This is the model class for table "pick_job".
 *
 * @property integer $id
 * @property integer $pickerId
 * @property string $type
 * @property string $createTime
 * @property integer $completed
 */
class PickJob extends \yii\db\ActiveRecord
{
    const SCENARIO_OUTGOING_START = 'outgoing_start';
    const SCENARIO_OUTGOING_PICK = 'outgoing_pick';

    const TYPE_OUTGOING = 'outgoing';
    const TYPE_SPEC_REQUEST = 'spec_request';

    public $outgoingSelected;

    public function behaviors()
    {
        return [
            'timestamp' => [
                'class' => 'yii\behaviors\TimestampBehavior',
                'attributes' => [
                    ActiveRecord::EVENT_BEFORE_INSERT => ['createTime']
                ],
            ],
        ];
    }

    /**
     * @inheritdoc
     */
    public static function tableName()
    {
        return 'pick_job';
    }

    /**
     * @inheritdoc
     */
    public function rules()
    {
        return [
            [['pickerId', 'createTime', 'completed'], 'integer'],
            [['type'], 'string', 'max' => 100]
        ];
    }


    public function beforeSave($insert)
    {
        if (parent::beforeSave($insert)) {
            if ($insert) {
                $this->pickerId = Yii::$app->user->id;
                $this->type = self::TYPE_OUTGOING;
            }
            return true;
        }

        return false;
    }


    public function afterSave($insert, $changedAttributes)
    {
        if ($insert) {

            if ($this->type == self::TYPE_OUTGOING) {
                $incoming = Incoming::find()->where(['outgoing_id' => $this->outgoingSelected])->joinWith('outgoing')->all();
                $outgoings = Outgoing::findAll($this->outgoingSelected);

                foreach ($outgoings as $outgoing) {
                    $outgoing->status = Outgoing::STATUS_PICKING;
                    $outgoing->save(false);
                }

                $incoming = $this->sortItems($incoming);

                $outgoingCells = [0]; // cell numbering starts from 1 so we fill in the first 0 element with stub

                foreach ($incoming as $i) {
                    $cell = array_search($i->outgoing_id, $outgoingCells);
                    if (!$cell) {
                        $outgoingCells[] = $i->outgoing_id; // reserve next cell number for this outgoing
                        $cell = array_search($i->outgoing_id, $outgoingCells);
                    }


                    $pickItem = new PickItem();

                    $pickItem->cell = $cell;
                    $pickItem->jobId = $this->id;
                    $pickItem->relatedId = $i->id;
                    $pickItem->relatedType = 'incoming';

                    $pickItem->save(false);


                }
            }
        }

        parent::afterSave($insert, $changedAttributes);
    }

    public function afterDelete()
    {
        $items = $this->getPickItems();
        foreach ($items as $item) {
            $incoming = Incoming::findOne($item->relatedId); // @TODO: when it's not just incomings - do a more complex logic here
            $outgoing = $incoming->outgoing;
            if ($outgoing->status <> Outgoing::STATUS_APPROVED) {
                $outgoing->status = Outgoing::STATUS_APPROVED;
                $outgoing->save();
            }

            $item->delete();
        }

        return parent::afterDelete();
    }


    /**
     * @return \yii\db\ActiveQuery
     */
    public function getPickItems()
    {
        return $this->hasMany(PickItem::className(), ['jobId' => 'id']);
    }

    private function _bdr_warehouse_extract($location)
    {
        // you can specify 'weight' and 'sort' (asc/desc) for every isle.
        // more-specific selectors should go before less specific
        // (So, if you want 'R1A-1' part of isle to use different sorting direction or weight,
        // it should go before 'R1A' in this list)

        $sort_order = array(
            'A' => array(
                'weight' => 5,
            ),
            'B' => array(
                'weight' => 10,
                'sort' => 'desc'
            ),
            'C' => array(
                'weight' => 15,
            ),
            'D' => array(
                'weight' => 20,
                'sort' => 'desc'
            ),
            'E' => array(
                'weight' => 25,
            ),
            'F' => array(
                'weight' => 30,
            ),
            'G' => array(
                'weight' => 35,
                'sort' => 'desc',
            ),
            'H' => array(
                'weight' => 40,
            ),
            'Z' => array(
                'weight' => 45,
            ),
            'OR' => array(
                'weight' => 50,
            ),
        );

        foreach ($sort_order as $part => $options) {
            if (stripos($location, $part) === 0) {
                return $options;
            }
        }

        // this location is in unknown isle, return default set of options
        return array('weight' => 1000);
    }

    private function _bdr_warehouse_sort_packages($a, $b)
    {
        $a_details = $this->_bdr_warehouse_extract($a['location']);
        $b_details = $this->_bdr_warehouse_extract($b['location']);

        // locations are in different isles, bubble up the location with lower weight
        if ($a_details['weight'] != $b_details['weight']) {
            return ($a_details['weight'] < $b_details['weight']) ? -1 : 1;
        }
        // locations are equal... do natural sorting by string

        /*$a_pos = ord($a['location'][0]);
        $b_pos = ord($b['location'][0]);
        if ($a_pos == $b_pos) {
        return 0;
        }

        return ($a < $b) ? -1 : 1;*/
        $sort = empty($a_details['sort']) ? 'asc' : $a_details['sort'];

        if ($sort == 'asc') {
            return strcasecmp($a['location'], $b['location']);
        } else {
            return strcasecmp($b['location'], $a['location']);
        }
    }

    private function sortItems($items)
    {
        $size = count($items)-1;
        if ($size > 0) {
            for ($i = $size; $i >= 0; $i--) {
                for ($j = 0; $j <= ($i - 1); $j++)
                    if ($this->_bdr_warehouse_sort_packages($items[$j], $items[$j + 1]) > 0) {
                        $k = $items[$j];
                        $items[$j] = $items[$j + 1];
                        $items[$j + 1] = $k;
                    }
            }
            return $items;
        } else {
            return $items;
        }
    }

    /**
     * @return \yii\db\ActiveQuery
     */
    public function getPicker()
    {
        return $this->hasOne(User::className(), ['id' => 'pickerId']);
    }

    /**
     * @inheritdoc
     */
    public function attributeLabels()
    {
        return [
            'id' => Yii::t('app', 'ID'),
            'pickerId' => Yii::t('app', 'Picker ID'),
            'type' => Yii::t('app', 'Type'),
            'createTime' => Yii::t('app', 'Create Time'),
            'completed' => Yii::t('app', 'Completed'),
        ];
    }


    public function scenarios()
    {
        $scenarios = [
            self::SCENARIO_OUTGOING_START => ['outgoingSelected']
        ];


        return array_merge(parent::scenarios(), $scenarios);
    }
}
