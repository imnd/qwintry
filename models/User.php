<?php
namespace app\models;

use Yii;
use yii\base\NotSupportedException;
use yii\behaviors\TimestampBehavior;
use yii\db\ActiveRecord;
use yii\web\IdentityInterface;

/**
 * User model
 *
 * @property integer $id
 * @property string $username
 * @property string $password_hash
 * @property string $password_reset_token
 * @property string $email
 * @property string $auth_key
 * @property integer $role
 * @property integer $status
 * @property integer $created_at
 * @property integer $updated_at
 * @property integer $first_name
 * @property integer $last_name
 * @property string $password write-only password
 */
class User extends ActiveRecord implements IdentityInterface
{
    const STATUS_BLOCKED = 0;
    const STATUS_DELETED = -1;
    const STATUS_ACTIVE = 10;

    const ROLE_CUSTOMER_ID = 8;
    const ROLE_STORE_OPERATOR_ID = 12;
    const ROLE_STORE_OWNER_ID = 14;
    const ROLE_WH_OPERATOR_ID = 16;
    const ROLE_ADMIN_ID = 20;

    const ROLE_CUSTOMER = 'customer';
    const ROLE_STORE_OPERATOR = 'store operator';
    const ROLE_STORE_OWNER = 'store owner';
    const ROLE_WH_OPERATOR = 'warehouse operator';
    const ROLE_ADMIN = 'admin';

    const PERM_CREATE = 'userCreate';
    const PERM_ADMINISTER = 'userAdminister'; // full access including deleting
    const PERM_MANAGE = 'userManage'; // lower level for wh operators
    const PERM_VIEW = 'userView';
    const PERM_UPDATE = 'userUpdate'; // update for store operators

    const SCENARIO_SIGNUP = 'signup';
    const SCENARIO_UPDATE = 'update';
    const SCENARIO_ADMIN_CREATE = 'adminCreate';
    const SCENARIO_ADMIN_UPDATE = 'adminUpdate';
    const SCENARIO_STORE_CREATE = 'storeCreate';
    const SCENARIO_STORE_UPDATE = 'storeUpdate';

    const PERM_BALANCE = 'topUpBalance';

    public $enteredPassword;

    /**
     * @inheritdoc
     */
    public static function tableName()
    {
        return '{{%user}}';
    }

    /**
     * (non-PHPdoc)
     * @see \yii\db\BaseActiveRecord::beforeSave($insert)
     */
    public function beforeSave($insert)
    {
        if (parent::beforeSave($insert)) {
            if ($insert) {
                $this->generateAuthKey();
                $this->api_key = $this->generateApiKey();
            }

            if (!empty($this->enteredPassword)) {
                $this->setPassword($this->enteredPassword);
            }

            //if ($insert && defined('ENDPOINT') && ENDPOINT == 'API') {
            if ($insert && !empty(Yii::$app->user->identity->store_id)) { // customer is created by store operator
                $this->store_id = Yii::$app->user->identity->store_id;
            }
            return true;
        }
    }

    /**
     * (non-PHPdoc)
     * @see \yii\db\BaseActiveRecord::afterSave($insert, $changedAttributes)
     */
    public function afterSave($insert, $changedAttributes)
    {

        \Yii::$app->db->createCommand("UPDATE {{%user}} SET username=:name WHERE id=:id",
            [':id' => $this->id, ':name' => $this->generateUsername()])
            ->execute(); // using raw sql to avoid avalanche of afterSave recursion

        parent::afterSave($insert, $changedAttributes);
    }

    public function generateUsername()
    {
        if (!is_numeric($this->id)) {
            die('cant generate username since user id is empty');
        }

        return $this->first_name . ' ' . $this->last_name . ' #' . $this->id;
    }

    static public function availableRoles()
    {
        return [
            self::ROLE_CUSTOMER_ID => self::ROLE_CUSTOMER,
            self::ROLE_STORE_OPERATOR_ID => self::ROLE_STORE_OPERATOR,
            self::ROLE_STORE_OWNER_ID => self::ROLE_STORE_OWNER,
            self::ROLE_WH_OPERATOR_ID => self::ROLE_WH_OPERATOR,
            self::ROLE_ADMIN_ID => self::ROLE_ADMIN
        ];
    }

    static public function availableStatuses()
    {
        return [
            self::STATUS_ACTIVE => 'active',
            self::STATUS_BLOCKED => 'blocked'
        ];
    }

    /**
     * @inheritdoc
     */
    public function behaviors()
    {
        return [
            TimestampBehavior::className(),
        ];
    }

    /**
     * @inheritdoc
     */
    public function rules()
    {
        return [
            ['external_id', 'unique', 'targetAttribute' => ['external_id', 'store_id']],
            [['email', 'first_name', 'last_name'], 'required'],
            [['first_name', 'last_name'], 'match', 'pattern' => '/^[a-zA-Z\s]+$/', 'message' => 'Only english letters allowed!'],
            ['email', 'email'],
            ['email', 'unique', 'message' => 'This email address has already been taken.',
                'on' => [self::SCENARIO_ADMIN_CREATE, self::SCENARIO_STORE_CREATE, 'signup', 'update', 'adminUpdate', 'api.create', 'api.update']],
            ['email', 'exist', 'message' => 'There is no user with such email.', 'on' => 'requestPasswordResetToken'],
            ['status', 'default', 'value' => self::STATUS_ACTIVE],
            ['status', 'in', 'range' => [self::STATUS_ACTIVE, self::STATUS_BLOCKED]],

            ['role', 'default', 'value' => self::ROLE_CUSTOMER],
            ['role', 'in', 'range' => array_keys(self::availableRoles())],
        ];
    }

    public function scenarios()
    {
        // login fields are in separate model LoginForm
        return array_merge(parent::scenarios(), [
            self::SCENARIO_SIGNUP => [
                'enteredPassword',
                'first_name',
                'last_name',
                'email',
                'phone',
                'website',
                'company_name'
            ],
            self::SCENARIO_UPDATE => [
                'enteredPassword',
                'first_name',
                'last_name',
                'email',
                'phone',
                'website',
                'company_name'
            ],
            self::SCENARIO_ADMIN_CREATE => [
                'enteredPassword',
                'first_name',
                'last_name',
                'email',
                'phone',
                'website',
                'company_name',
                'role',
                'status',
                'store_id'
            ],
            self::SCENARIO_ADMIN_UPDATE => [
                'enteredPassword',
                'first_name',
                'last_name',
                'email',
                'phone',
                'website',
                'company_name',
                'role',
                'status',
                'store_id'
            ],
            self::SCENARIO_STORE_CREATE => [
                'email',
                'first_name',
                'last_name',
                'phone',
                'external_id',
            ],
            self::SCENARIO_STORE_UPDATE => [
                'email',
                'first_name',
                'last_name',
                'phone',
                'external_id',
            ],
            'api.create' => [
                'email',
                'first_name',
                'last_name',
                'phone',
                'external_id',
                // 'company_name',
            ]
        ]);
    }

    /**
     * @inheritdoc
     */
    public static function findIdentity($id)
    {
        return static::findOne(['id' => $id, 'status' => self::STATUS_ACTIVE]);
    }

    /**
     * @return \yii\db\ActiveQuery
     */
    public function getStore()
    {
        return $this->hasOne(Store::className(), ['id' => 'store_id']);
    }

    /**
     * @inheritdoc
     */
    public static function findIdentityByAccessToken($token, $type = null)
    {
        return static::findOne(['api_key' => $token]);
    }

    public function generateApiKey($fieldName = 'api_key')
    {
        $apiKey = Yii::$app->getSecurity()->generateRandomString();
        while (static::findOne([$fieldName => $apiKey])) {
            $apiKey = $this->generateApiKey($fieldName);
        }

        return $apiKey;
    }

    /**
     * Finds user by username
     *
     * @param string $username
     * @return static|null
     */
    public static function findByEmail($email)
    {
        $q = static::find();

        $q->where(['email' => $email, 'status' => self::STATUS_ACTIVE]);

        $account = $q->one();

        if (!$account) {
            return false;
        }

        if ($account->role == User::ROLE_CUSTOMER_ID) {
            if (!$account->store_id) {
                Yii::$app->session->setFlash('error', strtr('You are not yet attached to any store, please contact administrator before login!', []));
                return false; // store has login disabled for customers
            }

            if ($account->store_id != Yii::$app->currentStore->id) {
                Yii::$app->session->setFlash('error', strtr('You can\'t login here, use <a href="{{store_url}}">store website</a> instead!',
                    ['{{store_url}}' => 'http://' . $account->store->domain]));
                return false; // do not allow regular customers to login on wrong domain
            }
        }

        return $account;
    }

    /**
     * Finds user by password reset token
     *
     * @param string $token password reset token
     * @return static|null
     */
    public static function findByPasswordResetToken($token)
    {
        $expire = Yii::$app->params['user.passwordResetTokenExpire'];
        $parts = explode('_', $token);
        $timestamp = (int)end($parts);
        if ($timestamp + $expire < time()) {
            // token expired
            return null;
        }

        return static::findOne([
            'password_reset_token' => $token,
            'status' => self::STATUS_ACTIVE,
        ]);
    }

    /**
     * @inheritdoc
     */
    public function getId()
    {
        return $this->getPrimaryKey();
    }

    /**
     * @inheritdoc
     */
    public function getAuthKey()
    {
        return $this->auth_key;
    }

    /**
     * @inheritdoc
     */
    public function validateAuthKey($authKey)
    {
        return $this->getAuthKey() === $authKey;
    }

    /**
     * Validates password
     *
     * @param string $password password to validate
     * @return boolean if password provided is valid for current user
     */
    public function validatePassword($password)
    {
        return Yii::$app->security->validatePassword($password, $this->password_hash);
    }

    /**
     * Generates password hash from password and sets it to the model
     *
     * @param string $password
     */
    public function setPassword($password)
    {
        $this->password_hash = Yii::$app->security->generatePasswordHash($password);
    }

    /**
     * Generates "remember me" authentication key
     */
    public function generateAuthKey()
    {
        $this->auth_key = Yii::$app->security->generateRandomString();
    }

    /**
     * Generates new password reset token
     */
    public function generatePasswordResetToken()
    {
        $this->password_reset_token = Yii::$app->security->generateRandomString() . '_' . time();
    }

    /**
     * Removes password reset token
     */
    public function removePasswordResetToken()
    {
        $this->password_reset_token = null;
    }

    /**
     * (non-PHPdoc)
     * @see \yii\db\BaseActiveRecord::fields()
     */
    public function fields()
    {
        $fields = parent::fields();
        unset($fields['auth_key'], $fields['password_hash'], $fields['password_reset_token']);
        return $fields;
    }

    public static function find()
    {
        return new UserQuery(get_called_class());
    }

    public function markAsDeleted()
    {
        $this->updateAttributes(array(
            'status' => self::STATUS_DELETED
        ));
        return true;
    }

    public function markAsActive()
    {
        return $this->updateAttributes(array(
            'status' => self::STATUS_ACTIVE
        ));
        return true;
    }

    /**
     * (non-PHPdoc)
     * @see \yii\db\BaseActiveRecord::afterFind()
     */
    /*public function afterFind()
    {
        $this->username = $this->first_name . ' ' . $this->last_name;
        $this->username = trim($this->username);
        parent::afterFind();
    }*/
}
