<?php

namespace app\models;

use Yii;
use \app\models\Store;
use \yii\db\ActiveRecord;

/**
 * This is the model class for table "transaction".
 *
 * @property string $id
 * @property string $type
 * @property string $user_id
 * @property string $store_id
 * @property string $amount
 * @property string $result
 * @property string $outgoing_id
 * @property string $note
 * @property string $ip
 * @property string $create_time
 * @property array $info
 */
class Transaction extends ActiveRecord
{
    /**
     * @inheritdoc
     */
    public static function tableName()
    {
        return 'transaction';
    }

    /**
     * @inheritdoc
     */
    public function rules()
    {
        return [
            [['amount'], 'required'],
            [['user_id', 'store_id', 'outgoing_id', 'create_time'], 'integer'],
            [['amount', 'result'], 'number'],
            [['note'], 'string', 'max' => 255],
            [['info'], 'string'],
            [['ip'], 'string', 'max' => 100]
        ];
    }

    /**
     * (non-PHPdoc)
     * @see \yii\base\Model::beforeValidate()
     */
    public function beforeValidate()
    {
        if (!empty($this->info) && !is_string($this->info)) {
            $this->info = serialize($this->info);
        }
        return parent::beforeValidate();
    }

    /**
     * (non-PHPdoc)
     * @see \yii\db\BaseActiveRecord::afterFind()
     */
    public function afterFind()
    {
        parent::afterFind();
        if (!empty($this->info) && is_string($this->info)) {
            $this->info = unserialize($this->info);
        }
    }

    /**
     * (non-PHPdoc)
     * @see \yii\base\Component::behaviors()
     */
    public function behaviors()
    {
        return [
            'timestamp' => [
                'class' => 'yii\behaviors\TimestampBehavior',
                'attributes' => [
                    ActiveRecord::EVENT_BEFORE_INSERT => ['create_time'],
                ],
            ],
        ];
    }

    /**
     * @inheritdoc
     */
    public function attributeLabels()
    {
        return [
            'id' => Yii::t('app', 'ID'),
            'user_id' => Yii::t('app', 'User ID'),
            'store_id' => Yii::t('app', 'Store ID'),
            'amount' => Yii::t('app', 'Amount'),
            'result' => Yii::t('app', 'Result'),
            'outgoing_id' => Yii::t('app', 'Outgoing ID'),
            'note' => Yii::t('app', 'Note'),
            'ip' => Yii::t('app', 'Ip'),
            'create_time' => Yii::t('app', 'Date'),
        ];
    }

    /**
     * @return \yii\db\ActiveQuery
     */
    public function getUser()
    {
        return $this->hasOne(User::className(), ['id' => 'user_id']);
    }

    /**
     * @return \yii\db\ActiveQuery
     */
    public function getStore()
    {
        return $this->hasOne(Store::className(), ['id' => 'store_id']);
    }

    public function transactions()
    {
        return [
            'default' => self::OP_ALL,
            // 'create' => self::OP_INSERT
        ];
    }

    /**
     * (non-PHPdoc)
     * @see \yii\db\BaseActiveRecord::beforeSave($insert)
     */
    public function beforeSave($insert)
    {
        if (!$this->isNewRecord) {
            throw new \Exception('You cant edit transaction!');
        }
        if (parent::beforeSave($insert)) {
            $this->ip = $_SERVER['REMOTE_ADDR'];
            $store = $this->store;
            $store->balance = $this->result = $store->balance + $this->amount;
            $this->current_user_id = Yii::$app->user->id;
            return $store->save(false);
        }
        return false;
    }
}
