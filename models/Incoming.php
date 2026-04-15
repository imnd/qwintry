<?php

namespace app\models;

use Yii;
use yii\db\ActiveRecord;
use yii\web\UploadedFile;
use app\helpers\FileHelper;
use app\helpers\WebhookHelper;
use app\components\PhotoManager;
use app\models\Logistics;

/**
 * This is the model class for table "incoming".
 *
 * @property string $id
 * @property string $status
 * @property string $weight
 * @property string $tracking
 * @property string $shop
 * @property string $user_id
 * @property string $outgoing_id
 * @property string $create_time
 * @property string $update_time
 * @property string $op_notes
 * @property string $cam_picture_id
 * @property integer $store_id
 * @property integer $hub_id
 */
class Incoming extends ActiveRecord
{
    public $cam_picture;
    public $cam_picture_id;
    public $cam_picture_base64; // for admin api
    public $cam_picture_base64_ext; // for admin api

    const STATUS_STOCK = 'stock';
    const STATUS_SENDING = 'sending';
    const STATUS_SENT = 'sent';
    const STATUS_SENT_BACK = 'sent_back';
    const STATUS_DISCARDED = 'discarded';

    const PERM_UPDATE = 'incomingUpdate';
    const PERM_UPDATE_ALL = 'incomingUpdateAll';
    const PERM_VIEW = 'incomingView';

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
    public static function tableName()
    {
        return 'incoming';
    }

    /**
     * @inheritdoc
     */
    public function rules()
    {
        return [
            [['cam_picture_base64', 'cam_picture_base64_ext', 'location'], 'safe'], // @TODO: implement scenarios() method to protect these!
            [['status', 'shop', 'weight', 'tracking', 'user_id', 'part_number'], 'required'],
            [['expected_incoming_id', 'user_id', 'outgoing_id', 'create_time', 'update_time', 'store_id'], 'integer'],
            ['weight', 'number'],
            ['status', 'string', 'max' => 50],
            ['tracking', function($attr) {
                $tracking = $this->$attr;
                if (strtolower(substr($tracking, 0, 2))==='no')
                    return;

                $incoming = (new \yii\db\Query)
                    ->from(self::tableName())
                    ->where(compact('tracking'))
                    ->one();

                if (!empty($incoming)) {
                    $this->addError($attr, \Yii::t('app', 'Incoming with this tracking "{tracking}" already exists!', ['tracking' => $this->$attr]));
                }
            }],
            [['tracking', 'shop', 'op_notes'], 'string', 'max' => 255],
            ['cam_picture_id', 'string', 'max' => 256],
        ];
    }

    public function beforeValidate()
    {
        if (!empty($this->user_id) && empty($this->store_id) && !empty($this->user)) {
            $this->store_id = $this->user->store_id;
        }
        if (empty($this->status)) {
            $this->status = 'stock';
        }
        return parent::beforeValidate();
    }

    public function beforeSave($insert)
    {
        if (!parent::beforeSave($insert)) {
            return false;
        }
        if ($insert) {
            if (empty($this->expected_incoming_id) && !empty($this->tracking)) {
                $this->expected_incoming_id = ExpectedIncoming::find()
                    ->where(['like', 'tracking', $this->trimmedTracking()])
                    ->andWhere(['user_id' => $this->user_id])
                    ->select('id')->scalar();
            }
        }
        return true;
    }

    public function afterSave($insert, $changedAttributes)
    {
        if ($insert || isset($changedAttributes['expected_incoming_id'])) {
            if (!empty($this->expected_incoming_id)) {
                $this->attachExpectedIncoming();
            }
        }
        if ($this->cam_picture_id) {
            $cameraFilePath = file_get_contents(Yii::getAlias('@privatefiles') . '/camera/' . $this->cam_picture_id . '.jpg');
            $file = new File;
            $file->relatedId = $this->id;
            $file->role = File::ROLE_PACKAGE_PHOTO;
            $file->base64Data = base64_encode($cameraFilePath);
            $file->base64Extension = 'jpg';
            if ($file->save() && Yii::$app->photoManager->format($file, 'package_photo')) {
                @unlink($cameraFilePath);
            }
        }

        // for admin api and warehouse
        if ($this->cam_picture_base64 && $this->cam_picture_base64_ext) {
            $file = new File;
            $file->relatedId = $this->id;
            $file->role = File::ROLE_PACKAGE_PHOTO;
            $file->base64Data = $this->cam_picture_base64;
            $file->base64Extension = $this->cam_picture_base64_ext;
            if (!$file->save()) {
                throw new Exception("Couldnt save base64 file!");
            }
        }

        // webhook
        WebhookHelper::send($this, $insert, $changedAttributes);

        parent::afterSave($insert, $changedAttributes);
    }

    public function trimmedTracking()
    {
        // trim USPS tracking for proper search
        if (substr($this->tracking, 0, 4) == '4201') {
            return substr($this->tracking, 8);
        } else {
            return $this->tracking;
        }
    }

    public function attachExpectedIncoming()
    {
        // copy customs declaration from expected incoming
        Declaration::cloneItemsByOwnerIds($this->id, [$this->expected_incoming_id], Declaration::OWNER_TYPE_EXPECTED_INCOMING, Declaration::OWNER_TYPE_INCOMING);

        $specRequests = SpecRequest::getByOwnerId($this->expected_incoming_id, Declaration::OWNER_TYPE_EXPECTED_INCOMING);
        foreach ($specRequests as $request) {
            $request->relatedType = Declaration::OWNER_TYPE_INCOMING;
            $request->relatedId = $this->id;
            $request->save();
        }

        $expected = $this->expectedIncoming;
        if ($expected) {
            $expected->received = 1;
            $expected->save();
        }
    }

    public function extraFields()
    {
        return ['specRequests', 'packageThumbnails', 'declaration', 'items'];
    }

    # "get" methods

    public function availableStatuses()
    {
        return [
            self::STATUS_STOCK => 'In stock',
            self::STATUS_SENDING => 'Sending',
            self::STATUS_SENT => Yii::t('app', 'Sent'),
            self::STATUS_SENT_BACK => Yii::t('app', 'Sent back'),
            self::STATUS_DISCARDED => Yii::t('app', 'Discarded')
        ];
    }

    /**
     * @inheritdoc
     */
    public function attributeLabels()
    {
        return [
            'id' => Yii::t('app', 'ID'),
            'status' => Yii::t('app', 'Status'),
            'weight' => Yii::t('app', 'Weight'),
            'tracking' => Yii::t('app', 'Tracking'),
            'shop' => Yii::t('app', 'Seller shop'),
            'user_id' => Yii::t('app', 'User ID'),
            'outgoing_id' => Yii::t('app', 'Outgoing ID'),
            'create_time' => Yii::t('app', 'Create Time'),
            'update_time' => Yii::t('app', 'Update Time'),
            'op_notes' => Yii::t('app', 'Op Notes'),
            'store_id' => Yii::t('app', 'Store ID'),
            'cam_picture_id' => Yii::t('app', 'Camera Picture File ID'),
            'cam_picture' => Yii::t('app', 'Camera Picture')
        ];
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
    public function getUser()
    {
        return $this->hasOne(User::className(), ['id' => 'user_id']);
    }

    /**
     * @return \yii\db\ActiveQuery
     */
    public function getExpectedIncoming()
    {
        return $this->hasOne(ExpectedIncoming::className(), ['id' => 'expected_incoming_id']);
    }

    /**
     * @return \yii\db\ActiveQuery
     */
    public function getOutgoing()
    {
        return $this->hasOne(Outgoing::className(), ['id' => 'outgoing_id']);
    }

    /**
     * @return \yii\db\ActiveQuery
     */
    public function getSpecRequests()
    {
        return $this
            ->hasMany(SpecRequest::className(), ['relatedId' => 'id'])
            ->where(['relatedType' => Declaration::OWNER_TYPE_INCOMING])
        ;
    }

    /**
     * @return \yii\db\ActiveQuery
     */
    public function getPackagePhotos()
    {
        return $this->hasMany(File::className(), ['relatedId' => 'id'])->where(['role' => File::ROLE_PACKAGE_PHOTO, 'modification' => 0]);
    }

    /**
     * @return \yii\db\ActiveQuery
     */
    public function getPackageThumbnails()
    {
        return $this->hasMany(File::className(), ['relatedId' => 'id'])
            ->where(
                [
                    'role' => File::ROLE_PACKAGE_PHOTO,
                    'modification' => PhotoManager::resolveModificationHash('package_photo', 'thumbnail')
                ]
            );
    }

    /**
     * Returns declaration
     * @return \yii\db\ActiveRecord
     */
    public function getDeclaration()
    {
        return $this
            ->hasOne(Declaration::className(), ['ownerId' => 'id'])
            ->where(['ownerType' => Declaration::OWNER_TYPE_INCOMING])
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
     * Returns declaration carrier
     * @return string
     */
    public function getDeclCarrier()
    {
        if ($declaration = $this->getDeclaration()->one())
            return $declaration->carrier;
    }
}
