<?php

namespace app\models;

use Yii;
use yii\db\ActiveRecord;
use app\models\Logistics;

/**
 * This is the model class for table "expected_incoming".
 *
 * @property string $id
 * @property string $tracking
 * @property string $user_id
 * @property string $shop
 * @property string $create_time
 * @property string $update_time
 * @property integer $store_id
 * @property integer $hub_id
 * @property bool $received
 * @property bool $processed
 */
class ExpectedIncoming extends ActiveRecord
{
    const PERM_CREATE = 'expectedCreate';
    const PERM_UPDATE_OWN = 'expectedUpdateOwn';
    const PERM_UPDATE_ALL = 'expectedUpdateAll';
    const PERM_ADMINISTER = 'expectedAdminister';

    /**
     * @inheritdoc
     */
    public static function tableName()
    {
        return 'expected_incoming';
    }

    public function behaviors()
    {
        return [
            'timestamp' => [
                'class' => 'yii\behaviors\TimestampBehavior',
                'attributes' => [
                    ActiveRecord::EVENT_BEFORE_INSERT => ['create_time', 'update_time'],
                    ActiveRecord::EVENT_BEFORE_UPDATE => 'update_time',
                ],
            ],
            'declaration' => [
                'class' => 'app\modules\api\behaviors\DeclarationBehavior',
            ],
        ];
    }

    /**
     * @inheritdoc
     */
    public function rules()
    {
        return [
            ['tracking', 'required'],
            ['user_notes', 'safe'],
            [['user_id', 'create_time', 'update_time', 'store_id', 'hub_id'], 'integer'],
            ['user_id', 'exist', 'targetClass' => User::className(), 'targetAttribute' => 'id'],
            [['tracking', 'shop'], 'string', 'max' => 255],
            ['processed', 'boolean'],
        ];
    }

    public function extraFields()
    {
        return ['specRequests', 'declaration', 'items'];
    }

    /**
     * (non-PHPdoc)
     * @see \yii\db\BaseActiveRecord::beforeSave($insert)
     */
    public function beforeSave($insert)
    {
        if (parent::beforeSave($insert)) {
            // default create scenario passes 'unsafe' fields like store_id and user_id
            // so it is important to override it here for 'unsafe' roles!
            // we do it like that to avoid creating adminCreate/storeCreate/customerCreate/adminUpdate/storeUpdate scenarios.

            if (Yii::$app->user->identity) {
                if (Yii::$app->user->identity->role == User::ROLE_CUSTOMER_ID) {
                    $this->user_id = Yii::$app->user->id;
                    $this->store_id = Yii::$app->user->identity->store_id;
                }

                if (in_array(Yii::$app->user->identity->role, [User::ROLE_STORE_OPERATOR_ID, User::ROLE_STORE_OWNER_ID])) {
                    $this->store_id = Yii::$app->user->identity->store_id;
                    if (!empty($this->user_id)) {
                        $user = User::findIdentity($this->user_id);
                        if ($user->store_id != $this->store_id) {
                            $this->addError('user_id', 'You should specify ID of a customer from your store.');
                        }
                    }
                }
            }
            if (empty($this->user_id)) {
                $this->addError('user_id', 'You should specify ID of a customer.');
                return false;
            }
            return true;
        }

        return false;
    }

    /**
     * @inheritdoc
     */
    public function attributeLabels()
    {
        return [
            'id' => Yii::t('app', 'ID'),
            'tracking' => Yii::t('app', 'Tracking'),
            'user_id' => Yii::t('app', 'User ID'),
            'shop' => Yii::t('app', 'Seller shop'),
            'create_time' => Yii::t('app', 'Create Time'),
            'update_time' => Yii::t('app', 'Update Time'),
            'store_id' => Yii::t('app', 'Store ID'),
            'hub_id' => Yii::t('app', 'Warehouse ID'),
            'user_notes' => Yii::t('app', 'Customer notes'),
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
    public function getIncoming()
    {
        return $this->hasOne(Incoming::className(), ['expected_incoming_id' => 'id']);
    }

    /**
     * @return \yii\db\ActiveQuery
     */
    public function getStore()
    {
        return $this->hasOne(Store::className(), ['id' => 'store_id']);
    }

    /**
     * @return \yii\db\ActiveQuery
     */
    public function getSpecRequests()
    {
        $query = SpecRequest::find();
        $query->multiple = true;
        if ($this->received && $this->incoming) {
            $query->where(['relatedType' => Declaration::OWNER_TYPE_INCOMING, 'relatedId' => $this->incoming->id]);
        } else {
            $query->where(['relatedType' => Declaration::OWNER_TYPE_EXPECTED_INCOMING, 'relatedId' => $this->id]);
        }
        return $query;
    }

    /**
     * Returns declaration
     * @return \yii\db\ActiveRecord
     */
    public function getDeclaration()
    {
        return $this
            ->hasOne(Declaration::className(), ['ownerId' => 'id'])
            ->where(['ownerType' => Declaration::OWNER_TYPE_EXPECTED_INCOMING])
        ;
    }

    /**
     * @return \yii\db\ActiveQuery
     */
    public function getItems()
    {
        if ($declaration = $this->getDeclaration()->one())
            return $declaration->getItems();
    }

    /**
     * Resolves related entity type and id for which special request should be really attached
     *
     * @return [] type & ID pair
     */
    public function resolveSpecRequestTypeAndRelatedId()
    {
        if (($incoming = $this->incoming) && $this->received) {
            return array(Declaration::OWNER_TYPE_INCOMING, $incoming->id);
        }
        return array(Declaration::OWNER_TYPE_EXPECTED_INCOMING, $this->id);
    }
}
