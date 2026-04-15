<?php

namespace app\models;

use Yii;
use yii\web\UploadedFile;
use app\helpers\WebhookHelper;
use yii\db\ActiveRecord;

/**
 * This is the model class for table "spec_request".
 *
 * @property integer $id
 * @property integer $authorId
 * @property string $customerNotes
 * @property string $relatedType
 * @property integer $relatedId
 * @property string $type
 * @property string $status
 * @property string $notes
 * @property integer $handling
 * @property integer $charge
 * @property integer $operatorId
 * @property integer $store_id
 * @property integer $hub_id
 *
 * @property User $operator
 */
class SpecRequest extends \yii\db\ActiveRecord
{
    const STATUS_ACTIVE = 'active';
    const STATUS_CANCELED = 'canceled';
    const STATUS_COMPLETED = 'completed';

    const TYPE_DIMENTIONS = 'dimensions';
    const TYPE_PHOTO = 'photo';
    const TYPE_PHOTO_COUPONS = 'photo_coupons';
    const TYPE_PHOTO_INVOICE = 'photo_invoice';
    const TYPE_PHOTO_LABEL = 'photo_label';
    const TYPE_CHECK = 'check';
    const TYPE_REPACK = 'repack';
    const TYPE_SEND_BACK = 'send_back';
    const TYPE_SEND_BACK_PART = 'send_back_part';
    const TYPE_CHECK_WEIGHT = 'check_weight';
    const TYPE_DIVIDE = 'divide';
    const TYPE_REMOVE = 'remove';
    const TYPE_MISC = 'misc';

    const PERM_INDEX = 'specRequestIndex';
    const PERM_CREATE = 'specRequestCreate';
    const PERM_VIEW = 'specRequestView';
    const PERM_UPDATE = 'specRequestUpdate';
    const PERM_DELETE = 'specRequestDelete';

    /**
     * File uploaded via create form by customer
     * @var \yii\web\UploadedFile
     */
    public $customerFile;

    /**
     * File uploaded via update form by store operator
     * @var \yii\web\UploadedFile
     */
    public $operatorFile;

    /**
     * @inheritdoc
     */
    public static function tableName()
    {
        return 'spec_request';
    }

    public function behaviors()
    {
        return [
            'timestamp' => [
                'class' => 'yii\behaviors\TimestampBehavior',
                'attributes' => [
                    ActiveRecord::EVENT_BEFORE_INSERT => ['createTime', 'updateTime'],
                    ActiveRecord::EVENT_BEFORE_UPDATE => 'updateTime',
                ],
            ], 
        ];
    }

    /**
     * @inheritdoc
     */
    public function rules()
    {
        return [
            [['customerNotes', 'status', 'notes'], 'string'],
            [['handling'], 'default', 'value' => 0],
            [['relatedType', 'relatedId', 'type', 'handling'], 'required'],
            [['relatedId', 'handling', 'charge', 'authorId'], 'integer'],
            [['relatedType'], 'string', 'max' => 200],
            [['type'], 'in', 'range' => array_keys(self::getAvailableTypes())],
            [['customerFile', 'operatorFile'], 'file', 'extensions' => ['gif', 'jpg', 'jpeg', 'png', 'pdf', 'svg']],
        ];
    }

    public function fields()
    {
        $fields = parent::fields();

        // remove fields that contain sensitive information
        unset($fields['operatorId']);

        return $fields;
    }

    /**
     * (non-PHPdoc)
     * @see \yii\base\Model::beforeValidate()
     */
    public function beforeValidate()
    {
        $this->customerFile = UploadedFile::getInstance($this, 'customerFile');
        $this->operatorFile = UploadedFile::getInstance($this, 'operatorFile');
        return parent::beforeValidate();
    }

    /**
     * (non-PHPdoc)
     * @see \yii\db\BaseActiveRecord::beforeSave($insert)
     */
    public function beforeSave($insert)
    {
        if (parent::beforeSave($insert)) {
            if ($relatedObject = $this->getRelatedObject()) {
                $this->store_id = $relatedObject->store_id;
                $this->hub_id = $relatedObject->hub_id;
            }
            return true;
        }
        return false;
    }

    /**
     * (non-PHPdoc)
     * @see \yii\db\BaseActiveRecord::afterSave($insert, $changedAttributes)
     */
    public function afterSave($insert, $changedAttributes)
    {
        if ($insert && !empty($this->customerFile)) {
            $file = new File();
            $file->relatedId = $this->id;
            $file->role = File::ROLE_SPEC_REQUEST_CUSTOMER;
            $file->fileUpload = $this->customerFile;
            $file->save();
        }
        if (!$insert && !empty($this->operatorFile)) {
            $file = new File();
            $file->relatedId = $this->id;
            $file->role = File::ROLE_SPEC_REQUEST_OPERATOR;
            $file->fileUpload = $this->operatorFile;
            $file->save();
        }
        // webhook
        if (!$insert) {
            WebhookHelper::send($this, $insert, $changedAttributes);
        }

        parent::afterSave($insert, $changedAttributes);
    }

    # "get" methods

    /**
     * @inheritdoc
     */
    public function attributeLabels()
    {
        return [
            'id' => 'Request ID',
            'customerNotes' => 'Customer Notes',
            'relatedType' => 'Related Type',
            'relatedId' => 'Related ID',
            'type' => 'Type of special request',
            'status' => 'Request status',
            'notes' => 'Operator Comments',
            'handling' => 'Additional handling fee',
            'charge' => 'Charge ($)',
            'operatorId' => 'Author ID',
            'customerFile' => 'Attach additional photos',
            'operatorFile' => 'Attach files into request (operator response)',
        ];
    }

    /**
     * @return \yii\db\ActiveQuery
     */
    public function getOperator()
    {
        return $this->hasOne(User::className(), ['id' => 'operatorId']);
    }

    /**
     * @return \yii\db\ActiveQuery
     */
    public function getAuthor()
    {
        return $this->hasOne(User::className(), ['id' => 'authorId']);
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
    public function getCustomerAttachments()
    {
        return $this->hasMany(File::className(), ['relatedId' => 'id'])->where(['role' => File::ROLE_SPEC_REQUEST_CUSTOMER]);
    }

    /**
     * @return \yii\db\ActiveQuery
     */
    public function getOperatorAttachments()
    {
        return $this->hasMany(File::className(), ['relatedId' => 'id'])->where(['role' => File::ROLE_SPEC_REQUEST_OPERATOR]);
    }

    /**
     * @return multitype:string Ambigous <string, string>
     */
    public static function getAvailableStatuses()
    {
        return [
            self::STATUS_ACTIVE => 'Active',
            self::STATUS_CANCELED => 'Canceled',
            self::STATUS_COMPLETED => 'Completed'
        ];
    }

    /**
     * @return multitype:string
     */
    public static function getAvailableTypes()
    {
        return [
            self::TYPE_DIMENTIONS => 'Measure clothes, shoes ($3 per item)',
            self::TYPE_PHOTO => 'Take a photo of item ($3 per package)',
            self::TYPE_PHOTO_COUPONS => 'Take a photo of coupons ($1 per coupon)',
            self::TYPE_PHOTO_INVOICE => 'Take a photo of invoice ($3 per package)',
            self::TYPE_PHOTO_LABEL => 'Take a photo of postal label ($1 per label)',
            self::TYPE_CHECK => 'Compare items with invoice information (from $3)',
            self::TYPE_REPACK => 'Re-pack outgoing parcel (from $5)',
            self::TYPE_SEND_BACK => 'Return back to shop, whole box ($5)',
            self::TYPE_SEND_BACK_PART => 'Return back to shop, partly ($7)',
            self::TYPE_CHECK_WEIGHT => 'Check package weight ($1)',
            self::TYPE_DIVIDE => 'Divide package in several parts (from $5)',
            self::TYPE_REMOVE => 'Remove package from my account - I don\'t need it! (free)',
            self::TYPE_MISC => 'Misc (from $1)',
        ];
    }

    /**
     * Returns map of available related types
     *
     * @return []
     */
    public static function getAvailableRelatedTypes()
    {
        return [
            Declaration::OWNER_TYPE_EXPECTED_INCOMING => 'Expected Incoming',
            Declaration::OWNER_TYPE_INCOMING => 'Incoming',
        ];
    }

    /**
     * Returns related object record
     *
     * @return \yii\db\ActiveRecord
     */
    public function getRelatedObject()
    {
        switch ($this->relatedType) {
            case Declaration::OWNER_TYPE_EXPECTED_INCOMING:
                return ExpectedIncoming::findOne($this->relatedId);
            case Declaration::OWNER_TYPE_INCOMING:
                return Incoming::findOne($this->relatedId);
        }
        return null;
    }

    /**
     * @param int $ownerId
     * @param string $ownerType
     * @return \yii\db\ActiveRecord array
     */
    public static function getByOwnerId($ownerId, $ownerType)
    {
        return self::findAll([
            'relatedId' => $ownerId,
            'relatedType' => $ownerType,
        ]);
    }
}
