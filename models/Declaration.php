<?php

namespace app\models;

use Yii;
use yii\db\ActiveQuery;

/**
 * This is the model class for table "declaration".
 *
 * @property string $id
 * @property string $country
 * @property string $type
 * @property string $weight
 * @property string $value
 *
 * @property Item[] $items
 */
class Declaration extends \yii\db\ActiveRecord
{
    // Values of field ownerType. Types of owner model.
    const OWNER_TYPE_INCOMING = 'incoming';
    const OWNER_TYPE_EXPECTED_INCOMING = 'expected_incoming';
    const OWNER_TYPE_OUTGOING = 'outgoing';

    public static function typeNames()
    {
        return [
            self::OWNER_TYPE_INCOMING => 'Incoming',
            self::OWNER_TYPE_EXPECTED_INCOMING => 'Expected incoming',
            self::OWNER_TYPE_OUTGOING => 'Outgoing'
        ];
    }

    /**
     * @inheritdoc
     */
    public static function tableName()
    {
        return 'declaration';
    }

    /**
     * @inheritdoc
     */
    public function rules()
    {
        return [
            [['country', 'carrier', 'weight', 'value'], 'required'],
            [['weight', 'value'], 'number'],
            [['country'], 'in', 'range' => array_keys(Logistics::getCountries())],
            ['carrier', 'in', 'range' => Logistics::getCarriers()],
            ['ownerType', 'in', 'range' => array_keys(self::getOwnerModelNames())],
        ];
    }

    /**
     * @inheritdoc
     */
    public function attributeLabels()
    {
        return [
            'id' => Yii::t('app', 'ID'),
            'country' => Yii::t('app', 'ISO country code'),
            'carrier' => Yii::t('app', 'Method'),
            'ownerType' => Yii::t('app', 'Owner type'),
            'weight' => Yii::t('app', 'Total weight of all items'),
            'value' => Yii::t('app', 'Total value of all items'),
        ];
    }

    /**
     * @inheritdoc
     * @return DeclarationQuery the active query used by this AR class.
     */
    public static function find()
    {
        return new DeclarationQuery(get_called_class());
    }

    /**
     * Get parent model by ownerId
     * @return \yii\db\ActiveQuery
     */
    public function getOwner()
    {
        $ownerModelName = $this->getOwnerModelName();
        return $ownerModelName::findOne([
            'id' => $this->ownerId,
        ]);
    }

    public static function getOwnerModelNames()
    {
        return [
            self::OWNER_TYPE_INCOMING => 'Incoming',
            self::OWNER_TYPE_EXPECTED_INCOMING => 'ExpectedIncoming',
            self::OWNER_TYPE_OUTGOING => 'Outgoing'
        ];
    }

    public static function ownerModelName($ownerType)
    {
        $ownerModelNames = self::getOwnerModelNames();
        if (!isset($ownerModelNames[$ownerType])) {
            throw new \Exception("No such owner type");
        }
        return '\app\models\\' . $ownerModelNames[$ownerType];
    }

    public function getOwnerModelName()
    {
        return self::ownerModelName($this->ownerType);
    }

    /**
     * @param \yii\db\ActiveRecord $owner
     * @return string
     */
    public static function getOwnerType(\yii\db\ActiveRecord $owner)
    {
        $ownerModelName = (new \ReflectionClass($owner))->getShortName();
        $ownerModelNames = self::getOwnerModelNames();
        $ownerType = array_search($ownerModelName, $ownerModelNames);
        return $ownerType;
    }

    /**
     * @param array $ownerIds
     * @param string $ownerType
     * @return \app\models\Declaration array
     */
    public static function findByOwnerIds(array $ownerIds, $ownerType)
    {
        return self::find()
            ->where([
                'ownerId' => $ownerIds,
                'ownerType' => $ownerType,
            ])
            ->all();
    }

    /**
     * @param int $ownerId
     * @param string $ownerType
     * @return \app\models\Declaration
     */
    public static function findByOwnerId($ownerId, $ownerType)
    {
        return self::find()
            ->where([
                'ownerId' => $ownerId,
                'ownerType' => $ownerType,
            ])
            ->one();
    }

    /**
     * @param int $ownerId
     * @param string $ownerType
     */
    public static function deleteByOwnerId($ownerId, $ownerType)
    {
        return self::deleteAll([
            'ownerType' => $ownerType,
            'ownerId' => $ownerId,
        ]);
    }

    /**
     * @param int $ownerId
     * @param string $ownerType
     * @param array $sortFields
     * @return \app\models\Item array
     */
    public static function getItemsByOwnerId($ownerId, $ownerType, array $sortFields=[])
    {
        if ($decl = self::findByOwnerId($ownerId, $ownerType)) {
            $query = $decl->getItems();
            if (!empty($sortFields))
                $query->orderBy($sortFields);

            return $query->all();
        }
    }

    /**
     * @param int $ownerId
     * @param string $ownerType
     * @param array $sortFields
     * @return \app\models\Item array
     */
    public static function getItemsByOwnerIds(array $ownerId, $ownerType, array $sortFields=[])
    {
        $items = [];
        if ($decls = self::findByOwnerIds($ownerId, $ownerType)) {
            foreach ($decls as $decl) {
                /**
                 * @var ActiveQuery $query
                 */
                $query = $decl->getItems();
                if (!empty($sortFields))
                    $query->orderBy($sortFields);

                $items = array_merge($items, $query->all());
            }
        }
        return $items;
    }

    /**
     * @param int $ownerId
     * @param string $ownerType
     */
    public static function cloneItemsByOwnerIds($id, array $ownerIds, $ownerTypeOld, $ownerTypeNew)
    {
        if ($items = self::getItemsByOwnerIds($ownerIds, $ownerTypeOld, [
            'descr' => SORT_ASC,
            'descrLocal' => SORT_ASC,
            'totalValue' => SORT_ASC,
        ])) {
            $decl = new Declaration;
            $decl->ownerType = $ownerTypeNew;
            $decl->ownerId = $id;
            $decl->carrier = $items[0]->declaration->carrier;
            $decl->save(false);
            $declTotalValue = $declTotalWeight = 0;
            $descr = $descrLocal = $totalValue = null;
            foreach ($items as $item) {
                if (
                       $item->descr === $descr
                    && $item->descrLocal === $descrLocal
                    && $item->totalValue === $totalValue
                    && isset($clone)
                ) {
                    $clone->totalWeight += $item->totalWeight;
                    $clone->totalValue += $item->totalValue;
                    $clone->quantity += $item->quantity;
                } else {
                    $clone = new Item;
                    $clone->declId = $decl->id;
                    $clone->descr = $descr = $item->descr;
                    $clone->descrLocal = $descrLocal = $item->descrLocal;
                    $clone->totalValue = $totalValue = $item->totalValue;
                    $clone->totalWeight = $item->totalWeight;
                    $clone->quantity = $item->quantity;
                    $clone->url = $item->url;
                }
                $clone->save();
                $declTotalValue += $item->totalValue;
                $declTotalWeight += $item->totalWeight;
            }
            $decl->value = $declTotalValue;
            $decl->weight = $declTotalWeight;
            $decl->save(false);
        }
    }

    /**
     * @param \yii\db\ActiveRecord $owner
     * @param string $ownerType
     * @return \app\models\Declaration
     */
    public static function getByOwner(\yii\db\ActiveRecord $owner, $ownerType=null)
    {
        if (is_null($ownerType))
            $ownerType = self::getOwnerType($owner);

        return self::find()->where([
            'ownerType' => $ownerType,
            'ownerId' => $owner->id
        ])->one();
    }

    /**
     * @param \yii\db\ActiveRecord $owner
     * @param string $ownerType
     * @return \app\models\Item array
     */
    public static function getItemsByOwner(\yii\db\ActiveRecord $owner, $ownerType=null)
    {
        if ($decl = self::getByOwner($owner, $ownerType))
            return $decl->getItems()->all();
    }

    /**
     * @param \yii\db\ActiveRecord $owner
     * @param string $ownerType
     * @return int
     */
    public static function getItemsCountByOwner(\yii\db\ActiveRecord $owner, $ownerType=null)
    {
        if ($decl = self::getByOwner($owner, $ownerType))
            return $decl->getItems()->count();
    }

    /**
     * @param \yii\db\ActiveRecord $owner
     * @param string $ownerType
     * @return int
     */
    public static function getItemsSumByOwner(\yii\db\ActiveRecord $owner, $ownerType=null)
    {
        if ($decl = self::getByOwner($owner, $ownerType))
            return intval($decl->getItems()->sum('totalValue'));

        return 0;
    }

    /**
     * @return \yii\db\ActiveQuery
     */
    public function getItems()
    {
        return $this->hasMany(Item::className(), ['declId' => 'id']);
    }
}
