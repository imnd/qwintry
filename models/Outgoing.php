<?php

namespace app\models;

use Yii;
use yii\db\ActiveRecord;
use app\helpers\WebhookHelper;
use app\models\Logistics;

/**
 * This is the model class for table "outgoing".
 *
 * @property string $id
 * @property integer $user_id
 * @property string $addr_line1
 * @property string $addr_line2
 * @property string $addr_city
 * @property string $addr_state
 * @property string $addr_zip
 * @property string $addr_country
 * @property string $user_title
 * @property string $tracking
 * @property string $weight
 * @property string $status
 * @property string $phone
 * @property string $mail
 * @property integer $remove_invoices
 * @property integer $security_tape
 * @property integer $insurance
 * @property string $user_notes
 * @property string $operator_notes
 * @property string $type
 * @property string $first_name
 * @property string $last_name
 * @property string $first_name_rus
 * @property string $last_name_rus
 * @property string $patronymic_rus
 * @property integer $store_id
 */
class Outgoing extends \yii\db\ActiveRecord
{
    const STATUS_CREATED = 'created';
    const STATUS_APPROVED = 'approved';
    const STATUS_PICKING = 'picking';
    const STATUS_PICKED = 'picked';
    const STATUS_CONTAINERIZED = 'containerized';
    const STATUS_INVOICE_CREATED = 'invoice_created';
    const STATUS_INVOICE_PAID = 'invoice_paid';
    const STATUS_SENT = 'sent';

    const PERM_CREATE = 'outgoingCreate';
    const PERM_UPDATE_OWN = 'outgoingUpdateOwn';
    const PERM_UPDATE_ALL = 'outgoingUpdateAll';
    const PERM_ADMINISTER = 'outgoingAdminister';
    const PERM_PAY = 'outgoingPay';

    const TYPE_INVENTORY = 'inventory';
    const TYPE_INCOMING = 'incoming';

    const SCENARIO_CREATE = 'create';
    const SCENARIO_UPDATE = 'update';
    const SCENARIO_ADMIN_CREATE = 'adminCreate';
    const SCENARIO_ADMIN_UPDATE = 'adminUpdate';
    const SCENARIO_STORE_CREATE = 'storeCreate';
    const SCENARIO_STORE_UPDATE = 'storeUpdate';
    const SCENARIO_API_CREATE = 'apiCreate';
    const SCENARIO_ADMIN_INVOICE = 'adminInvoice';

    const PDF_ICON = 'pdf.png';

    public $inventorySelected;
    public $incomingSelected = [];

    public $totalPrice;
    public $declarations;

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
        ];
    }

    /**
     * @inheritdoc
     */
    public static function tableName()
    {
        return 'outgoing';
    }

    public function fields()
    {
        $fields = parent::fields();

        // remove fields that contain sensitive information
        unset($fields['shipping_internal_cost']);

        return $fields;
    }

    public function extraFields()
    {
        return ['address', 'storeInvoice', 'declaration', 'items'];
    }

    /**
     * @inheritdoc
     */
    public function rules()
    {
        return [
            [['inventorySelected', 'incomingSelected'], 'safe'],
            [['incomingSelected', 'store_id', 'method', 'user_id', 'remove_invoices', 'security_tape', 'insurance'], 'required'],
            // check if incoming exists and belongs to user
            ['incomingSelected', function($attr) {
                if ($this->isNewRecord) {
                    foreach ($this->incomingSelected as $incomingId) {
                        $incoming = Incoming::findOne([
                            'id' => $incomingId,
                            'user_id' => $this->user_id
                        ]);
                        if (!$incoming || $incoming->status != Incoming::STATUS_STOCK) {
                            $this->addError($attr, \Yii::t('app', 'You can only consolidate incomings that are available for consolidation, incoming #{id} is not available!', ['id' => $incomingId]));
                        }
                    }
                }
            }],
            // check if the declaration filled in
            ['incomingSelected', function($attr) {
                foreach ($this->incomingSelected as $incomingId) {
                    if (empty(Item::getDeclStatuses($incomingId, Declaration::OWNER_TYPE_INCOMING))) {
                        $this->addError($attr, \Yii::t('app', 'Please fill in the declaration for the incoming #{id} before consolidation!', ['id' => $incomingId]));
                    }
                }
            }],
            // check if the selected incomings has right delivery method the same as  declaration
            ['incomingSelected', function($attr) {
                $incomings = Incoming::findAll(['id' => $this->incomingSelected]);
                foreach ($incomings as $incoming) {
                    if ($incoming->getDeclCarrier()!=Logistics::getCarrier($this->method)) {
                        $this->addError('declarations', 'One of selected incoming declarations has wrong delivery method');
                        return false;
                    }
                }
            }],
            ['user_id', 'checkStoreCustomer', 'except' => [self::SCENARIO_ADMIN_CREATE, self::SCENARIO_ADMIN_UPDATE]],
            [['user_id', 'remove_invoices', 'security_tape', 'insurance'], 'integer'],
            [['weight'], 'number'],
            [['user_notes', 'operator_notes'], 'string'],
            [['tracking'], 'string', 'max' => 255],
            [['user_title'], 'string', 'max' => 150],
            [['status', 'type', 'deliveryPickup'], 'string', 'max' => 100],
            [['insurance', 'remove_invoices', 'security_tape'], 'boolean'],
            ['dimensions', 'match', 'pattern' => '#\d+x\d+x\d+#'],
            ['declType', 'in', 'range' => Logistics::getCarriers()],
            [['deliveryType'], 'in', 'range' => Logistics::getDeliveryTypes()],
            [['weight', 'dimensions'], 'required', 'on' => self::SCENARIO_ADMIN_INVOICE],
        ];
    }

    /**
     * (non-PHPdoc)
     * @see \yii\base\Model::beforeValidate()
     */
    public function beforeValidate()
    {
        if ($this->getScenario() == self::SCENARIO_API_CREATE || $this->getScenario() == self::SCENARIO_STORE_CREATE) {
            if (empty($this->user_id) && !empty(Yii::$app->user->identity)) {
                $this->user_id = Yii::$app->user->identity->getId();
            }
            if (!empty($this->user_id)) {
                $this->store_id = $this->user->store_id;
            }
        }

        return parent::beforeValidate();
    }

    public function beforeSave($insert)
    {
        if (parent::beforeSave($insert)) {
            if ($this->isNewRecord) {
                $this->status = self::STATUS_CREATED;
            }
            $this->hub_id = 1;
            return true;
        }
        return false;
    }

    public function afterSave($insert, $changedAttributes)
    {
        self::incomingAfterSave($insert, $changedAttributes);
        // logging
        $this->logging($insert);
        // update passport files
        $this->updateFiles();
        // webhook
        if (!$insert) {
            WebhookHelper::send($this, $insert, $changedAttributes);
        }

        parent::afterSave($insert, $changedAttributes);
    }

    public function afterDelete()
    {
        $this->incomingAfterDelete();

        return parent::afterDelete();
    }

    public function beforeDelete()
    {
        if ($declaration = $this->getDeclaration()->one())
            $declaration->delete();

        return parent::beforeDelete();
    }

    public function scenarios()
    {
        $safeFields = [
            'addr_line1',
            'addr_line2',
            'addr_city',
            'addr_state',
            'addr_zip',
            'addr_country',
            'user_title',
            'phone',
            'mail',
            'remove_invoices',
            'insurance',
            'security_tape',
            'user_notes',
            'first_name',
            'last_name',
            'first_name_rus',
            'last_name_rus',
            'patronymic_rus',
            'method',
            'inventorySelected',
            'incomingSelected',
            'autoCharge',
            'deliveryType',
            'deliveryPickup',
        ];

        $invoiceFields = [
            'dimensions',
            'weight',
            'invoice_packing',
            'invoice_shipping',
            'invoice_materials',
            'invoice_insurance',
            'invoice_security_tape',
            'invoice_storage',
            'invoice_consolidation',
            'invoice_spec_requests',
            'invoice_other',
            'invoice_total',
            'invoice_paid',
            'shipping_retail_cost',
            'shipping_internal_cost'
        ];

        $adminFields = [
            'tracking',
            'status',
            'operator_notes',
            'user_id',
            'type',
            'create_time',
            'update_time',
            'shipping_label_file',
        ];

        $allAdmin = array_merge($safeFields, $adminFields, $invoiceFields);

        return array_merge(parent::scenarios(), [
            self::SCENARIO_CREATE => $safeFields,
            self::SCENARIO_UPDATE => $safeFields,
            self::SCENARIO_STORE_CREATE => array_merge($safeFields, ['user_id']),
            self::SCENARIO_API_CREATE => array_merge($safeFields, ['user_id']),
            self::SCENARIO_ADMIN_CREATE => $allAdmin,
            self::SCENARIO_ADMIN_UPDATE => $allAdmin,
            self::SCENARIO_ADMIN_INVOICE => ['weight', 'dimensions'] // the invoice form has 
            // many more fields but they are retrieved directly from $_POST and we do not do any fancy validation there
        ]);
    }

    /**
     * logging
     */
    private function logging($insert)
    {
        if (!$insert) {
            if (!empty($changedAttributes)) {
                $diff = array();
                foreach ($changedAttributes as $attrName => $oldAttrValue) {
                    if ($oldAttrValue == $this->{$attrName}) continue;
                    $diff[$attrName] = [$oldAttrValue, $this->{$attrName}];
                }

                //if (count($diff) > 1) {
                unset($diff['update_time']);
                //}

                Yii::info(serialize($diff), 'outgoing_' . $this->id);
            }
        }
    }

    /**
     * update passport files
     */
    private function updateFiles()
    {
        // delete passport files
        if (!isset($_POST['file']))
            File::deleteAllByCond([
                'role' => File::ROLE_PASSPORT,
                'relatedId' => $this->id
            ]);

        // save passport files
        if (isset($_POST['address']) && isset($_POST['address']['passportFiles'])) {
            // /api/outgoing/create
            $files = $_POST['address']['passportFiles'];
            foreach ($files as $file) {
                $fileModel = new File;
                $fileModel->base64Extension = $file['base64Extension'];
                $fileModel->base64Data = $file['base64Data'];
                $fileModel->role = File::ROLE_PASSPORT;
                $fileModel->relatedId = $this->id;
                $fileModel->store_id = $this->store_id;
                $fileModel->save();
            }
        } else if (isset($_POST['file'])) {
            // Delete those that deleted on form
            if ($ids = array_filter($_POST['file']['id'])) {
                $files = File::find()
                    ->where([
                        'role' => File::ROLE_PASSPORT,
                        'relatedId' => $this->id
                    ])
                    ->andWhere(['NOT IN', 'id', $ids])
                    ->all();
                foreach ($files as $file) {
                    $file->delete();
                }
            }
            // Save the remaining (new and old)
            $files = \app\helpers\ArrayHelper::transposeArray($_POST['file']);
            foreach ($files as $file) {
                if (empty($file['id'])) {
                    $fileModel = new File;
                    $fileModel->uploadName = $file['name'];
                    $fileModel->relatedId = $this->id;
                    $fileModel->role = File::ROLE_PASSPORT;
                    $fileModel->save();
                }
            }
        }
    }

    public function inventoryAfterSave($insert, $changedAttributes)
    {
        if (!empty($insert)) {
            foreach ($this->inventorySelected as $inventoryId => $qty) {
                if (!empty($qty)) {
                    $item = new OutgoingInventory;
                    $item->quantity = $qty;
                    $item->outgoing_id = $this->id;
                    $item->inventory_id = $inventoryId;
                    $item->save();

                    $change = new InventoryChange;
                    $change->note = 'Order created: #' . $this->id;
                    $change->qty_change = -$qty;
                    $change->inventory_id = $inventoryId;
                    $change->user_id = Yii::$app->user->id;
                    $change->outgoing_id = $this->id;
                    $change->save();
                }
            }
        } else {
            if (!empty($this->inventorySelected)) {
                $unchangedInventoryQty = $this->getInventoryIdQtyPairs();
                //$unchangedInventory = $this->getInventory();

                foreach ($this->inventorySelected as $inventoryId => $qty) {
                    // new item was added
                    if (empty($unchangedInventoryQty[$inventoryId])) {
                        if (!empty($qty)) {
                            $item = new OutgoingInventory;
                            $item->quantity = $qty;
                            $item->outgoing_id = $this->id;
                            $item->inventory_id = $inventoryId;
                            $item->save();

                            $change = new InventoryChange;
                            $change->note = 'Order updated: #' . $this->id;
                            $change->qty_change = -$qty;
                            $change->inventory_id = $inventoryId;
                            $change->user_id = Yii::$app->user->id;
                            $change->outgoing_id = $this->id;
                            $change->save();
                        }
                        // existing item was updated or removed
                    } else if ($unchangedInventoryQty[$inventoryId] != $qty) {
                        $item = OutgoingInventory::findOne([
                            'outgoing_id' => $this->id,
                            'inventory_id' => $inventoryId
                        ]);
                        if (!empty($qty)) {
                            // UPDATE
                            $change = new InventoryChange;
                            $change->note = 'Order updated: #' . $this->id;
                            $change->qty_change = -($qty - $item->quantity);
                            $change->inventory_id = $inventoryId;
                            $change->user_id = Yii::$app->user->id;
                            $change->outgoing_id = $this->id;
                            $change->save();

                            $item->quantity = $qty;
                            $item->save();
                        } else {
                            // REMOVE
                            $change = new InventoryChange;
                            $change->note = 'Order updated: #' . $this->id;
                            $change->qty_change = $item->quantity;
                            $change->inventory_id = $inventoryId;
                            $change->user_id = Yii::$app->user->id;
                            $change->outgoing_id = $this->id;
                            $change->save();

                            $item->delete();
                        }
                    }
                }
            }
            //var_dump($unchangedInventory);
            //var_dump($this->inventorySelected);die();
        }
    }

    public function incomingAfterSave($insert, $changedAttributes)
    {
        if ($insert) {
            foreach ($this->incomingSelected as $incomingId) {
                $incoming = Incoming::findOne($incomingId);
                $incoming->outgoing_id = $this->id;
                $incoming->status = Incoming::STATUS_SENDING;
                $incoming->save();
            }
            $this->mergeDeclaration();
        } else {
            // if this update can remove or add incomings - do more checks
            if (!empty($this->incomingSelected)) {
                $all = Incoming::find()->where(['outgoing_id' => $this->id])->select('id')->column();
                foreach ($this->incomingSelected as $id) {
                    $key = array_search($id, $all);
                    if ($key !== false) {
                        unset($all[$key]);
                    }
                }
                if (count($all)) {
                    // removed packages
                    $removed = Incoming::find()->where(['id' => $all])->all();
                    foreach ($removed as $r) {
                        $r->outgoing_id = null;
                        $r->status = Incoming::STATUS_STOCK;
                        $r->save();
                    }
                    $this->mergeDeclaration();
                    Yii::$app->session->setFlash('success',
                        strtr('Removed {count} incomings from outgoing, remerged declaration',
                            ['{count}' => count($removed)]));
                }

                $incomingAdded = Incoming::findAll(['id' => $this->incomingSelected, 'status' => Incoming::STATUS_STOCK]);

                if (count($incomingAdded)) {
                    foreach ($incomingAdded as $incoming) {
                        $incoming->outgoing_id = $this->id;
                        $incoming->status = Incoming::STATUS_SENDING;
                        $incoming->save();
                    }
                    $this->mergeDeclaration();
                    Yii::$app->session->setFlash('success',
                        strtr('Added {count} new incomings to outgoing, remerged declaration',
                            ['{count}' => count($incomingAdded)]));
                }
            }
        }
    }

    public function mergeDeclaration()
    {
        $incomingIds = [];
        foreach ($this->incoming as $incoming) {
            $incomingIds[] = $incoming->id;
        }
        // cleanup old
        Declaration::deleteByOwnerId($this->id, Declaration::OWNER_TYPE_OUTGOING);
        // copy customs declaration from incoming
        Declaration::cloneItemsByOwnerIds($this->id, $incomingIds, Declaration::OWNER_TYPE_INCOMING, Declaration::OWNER_TYPE_OUTGOING);
    }

    /**
     * Checks whether selected user is a customer of current store
     *
     * @return void
     */
    public function checkStoreCustomer()
    {
        $user = User::findOne($this->user_id);
        if ($user && $user->store_id != $this->store_id) {
            $this->addError('user_id', 'Selected user is not a customer of your store.');
        }
    }

    /**
     * @inheritdoc
     */
    public function attributeLabels()
    {
        return [
            'id' => Yii::t('app', 'ID'),
            'user_id' => Yii::t('app', 'User ID'),
            'user_title' => Yii::t('app', 'User Title'),
            'tracking' => Yii::t('app', 'Tracking'),
            'weight' => Yii::t('app', 'Weight'),
            'status' => Yii::t('app', 'Status'),
            'phone' => Yii::t('app', 'Phone'),
            'mail' => Yii::t('app', 'Mail'),
            'remove_invoices' => Yii::t('app', 'Remove Invoices'),
            'security_tape' => Yii::t('app', 'Security Tape'),
            'insurance' => Yii::t('app', 'Insurance'),
            'user_notes' => Yii::t('app', 'User Notes'),
            'operator_notes' => Yii::t('app', 'Operator Notes'),
            'type' => Yii::t('app', 'Type'),
            'first_name' => Yii::t('app', 'First Name'),
            'last_name' => Yii::t('app', 'Last Name'),
            'first_name_rus' => Yii::t('app', 'First Name Rus'),
            'last_name_rus' => Yii::t('app', 'Last Name Rus'),
            'patronymic_rus' => Yii::t('app', 'Patronymic Rus'),
            'autoCharge' => Yii::t('app', 'Charge the invoice automatically'),
        ];
    }

    public function inventoryAfterDelete()
    {
        $inventoryQty = $this->inventoryQty;

        foreach ($inventoryQty as $qty) {
            $qty->delete();
        }
    }

    public function incomingAfterDelete()
    {
        $incomings = Incoming::find()->where(['outgoing_id' => $this->id])->all();
        foreach ($incomings as $incoming) {
            $incoming->status = Incoming::STATUS_STOCK;
            $incoming->save();
        }
    }

    /**
     * Make payment for outgoing
     * 
     * @return boolean
     */
    public function saveAsPaid()
    {
        if ($this->invoice_paid) {
            throw new \Exception("Outgoing " . $this->id . " is already paid!");
        }
        if (!$this->storeInvoice) {
            throw new \Exception("Outgoing " . $this->id . " has no invoice!");
        }

        $user = $this->user;
        $store = $this->store;

        $transaction = new Transaction;
        $transaction->user_id = $user->id;
        $transaction->store_id = $store->id;
        $transaction->amount = -$this->storeInvoice->total;
        $transaction->note = 'Payment for outgoing #' . $this->id;
        $transaction->outgoing_id = $this->id;

        if ($transaction->save()) {
            $this->status = Outgoing::STATUS_INVOICE_PAID;
            $this->invoice_paid = 1;
            return $this->save(false, ['status', 'invoice_paid']);
        }

        return false;
    }

    # "get" methods

    public function availableStatuses()
    {
        return [
            self::STATUS_CREATED => 'Created',
            self::STATUS_APPROVED => 'Approved',
            self::STATUS_PICKING => 'Picking',
            self::STATUS_PICKED => 'Picked',
            self::STATUS_CONTAINERIZED => 'Containerized',
            self::STATUS_INVOICE_CREATED => 'Invoice created',
            self::STATUS_INVOICE_PAID => 'Invoice paid',
            self::STATUS_SENT => 'Sent'
        ];
    }

    /**
     * Returns list of delivery locations
     * from http://logistics.qwintry.com/api/locations-list
     * @return array
     */
    public function getLocationsList()
    {
        $locations = Yii::$app->qwlogist->getLocationsList();
        $list = [];
        foreach ($locations as $city=>$location) {
            $list[$city] = [];
            if (!empty($location['pickup_points']))
                foreach ($location['pickup_points'] as $key=>$point)
                    $list[$city][$key] = $point['addr'];
        }
        return $list;
    }

    public function getLog()
    {
        return (new \yii\db\Query())
            ->select('log_time, prefix, message')
            ->where(['category' => 'outgoing_' . $this->id])
            ->from('log')
            ->limit(100)
            ->all();
    }

    public function getInventoryChangesDataProvider()
    {
        $q = InventoryChange::find()->where(['outgoing_id' => $this->id]);
        return new \yii\data\ActiveDataProvider([
            'query' => $q,
            'pagination' => [
                'pageSize' => 0,
            ],
        ]);
    }

    /**
     * @return \yii\db\ActiveQuery
     */
    public function getInventory()
    {
        return $this->hasMany(Inventory::className(), ['outgoing_id' => 'id'])->via('inventoryQty');
    }

    /**
     * @return \yii\db\ActiveQuery
     */
    public function getInventoryQty()
    {
        return $this->hasMany(OutgoingInventory::className(), ['outgoing_id' => 'id']);
    }

    public function getInventoryIdQtyPairs()
    {
        $inventoryQty = $this->getInventoryQty()->joinWith('inventoryItem')->all();

        $items = [];

        foreach ($inventoryQty as $qty) {
            $items[$qty->inventoryItem->id] = $qty->quantity;
        }

        return $items;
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
        return $this->hasMany(Incoming::className(), ['outgoing_id' => 'id']);
    }

    /**
     * Retrieves the list of incoming packages available for outgoing in current scenario
     * $userId is the masqueraded user in case order is created by admin or store operator. If it is empty, current user id is used.
     */
    public function getAvailableIncoming($userId = null)
    {
        // @TODO: this only needed to Outgoing[type=incoming]
        $query = Incoming::find();

        // current user can create outgoing order on behalf of customer
        $canMask = in_array($this->scenario, [Outgoing::SCENARIO_ADMIN_CREATE, Outgoing::SCENARIO_STORE_CREATE]);

        if (!empty($userId) && $canMask) {
            $userId = (int)$userId;
            $query->andWhere(['user_id' => $userId]);
        } else {
            $query->andWhere(['user_id' => $this->user_id ?: Yii::$app->user->id]);
        }

        if ($this->scenario == Outgoing::SCENARIO_STORE_CREATE || $this->scenario == Outgoing::SCENARIO_API_CREATE) {
            // additional security check
            $query->andWhere(['store_id' => Yii::$app->user->identity->store_id]);
        }

        $query->andWhere(['status' => Incoming::STATUS_STOCK]);

        if (in_array($this->scenario, [Outgoing::SCENARIO_UPDATE, Outgoing::SCENARIO_ADMIN_UPDATE, Outgoing::SCENARIO_STORE_UPDATE])) {
            $query->union(Incoming::find()->where(['outgoing_id' => $this->id]));
        }

        return $query->all();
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
    public function getCustomerInvoice()
    {
        return $this->hasOne(Invoice::className(), ['id' => 'customerInvoiceId']);
    }

    /**
     * Returns declaration
     * @return \yii\db\ActiveRecord
     */
    public function getDeclaration()
    {
        return $this
            ->hasOne(Declaration::className(), ['ownerId' => 'id'])
            ->where(['ownerType' => Declaration::OWNER_TYPE_OUTGOING])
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
     * @return \yii\db\ActiveQuery
     */
    public function getStoreInvoice()
    {
        return $this->hasOne(Invoice::className(), ['id' => 'storeInvoiceId']);
    }

    /**
     * @return \yii\db\ActiveQuery
     */
    public function getAddress()
    {
        return $this->hasOne(Address::className(), ['id' => 'addressId']);
    }

    /**
     * @return \yii\db\ActiveQuery
     */
    public function getPassportFiles()
    {
        return $this
            ->hasMany(File::className(), ['relatedId' => 'id'])
            ->where([
                'role' => File::ROLE_PASSPORT,
                'modification' => 0,
            ]);
    }

    /**
     * @return \yii\db\ActiveQuery
     */
    public function getPassportFilesList()
    {
        $result = [];
        $files = $this->passportFiles;
        foreach ($files as $file) {
            $fileType = $file->fileType;
            $result[] = [
                'id'=>$file->id,
                'name'=>$file->fileName,
                'type'=>$fileType,
                'thumbnail'=>($fileType==='image' ? $file->getUrl() : Yii::getAlias(Yii::$app->params['imagesUrl']) . '/' . self::PDF_ICON),
                'original'=>$file->getUrl(),
            ];
        }
        return $result;
    }
}
