<?php

namespace app\models\admin;

use Yii;
use yii\base\Model;
use yii\data\ActiveDataProvider;
use app\models\Store;
use app\models\User;

/**
 * StoreSearch represents the model behind the search form about `app\models\Store`.
 */
class StoreSearch extends Store
{
    /**
     * @inheritdoc
     */
    public function rules()
    {
        return [
            [['id'], 'integer'],
            [['domain', 'name'], 'safe'],
        ];
    }

    /**
     * @inheritdoc
     */
    public function scenarios()
    {
        // bypass scenarios() implementation in the parent class
        return Model::scenarios();
    }

    /**
     * Creates data provider instance with search query applied
     *
     * @param array $params
     *
     * @return ActiveDataProvider
     */
    public function search($params)
    {
        $query = Store::find();

        $countIncomingSubquery = (new \yii\db\Query())->select(['store_id', 'COUNT(id) as incomingCount'])->from('incoming')->groupBy('store_id');
        $query->addSelect(['store.*', 'IFNULL(inc.incomingCount, 0) as incomingCount']);
        $query->leftJoin(['inc' => $countIncomingSubquery], 'inc.store_id = store.id');

        $countOutgoingSubquery = (new \yii\db\Query())->select(['store_id', 'COUNT(id) as outgoingCount'])->from('outgoing')->groupBy('store_id');
        $query->addSelect(['IFNULL(out.outgoingCount, 0) as outgoingCount']);
        $query->leftJoin(['out' => $countOutgoingSubquery], 'out.store_id = store.id');

        $countCustomerSubquery = (new \yii\db\Query())->select(['store_id', 'COUNT(id) as customerCount'])->from('user')
            ->where('role = :role', [':role' => User::ROLE_CUSTOMER_ID])->groupBy('store_id');
        $query->addSelect(['IFNULL(cust.customerCount, 0) as customerCount']);
        $query->leftJoin(['cust' => $countCustomerSubquery], 'cust.store_id = store.id');


        //$query->addSelect('store.*, (SELECT COUNT(id) FROM incoming GROUP BY store_id) as incomingCount');
        //dpm($query->__toString());

        $dataProvider = new ActiveDataProvider([
            'query' => $query,
            'sort' => ['attributes' => ['id', 'name', 'balance', 'incomingCount', 'outgoingCount', 'customerCount']]
        ]);

        if (!($this->load($params) && $this->validate())) {
            return $dataProvider;
        }

        $query->andFilterWhere([
            'id' => $this->id,
        ]);

        $query->andFilterWhere(['like', 'domain', $this->domain])
            ->andFilterWhere(['like', 'name', $this->name]);

        return $dataProvider;
    }
}
