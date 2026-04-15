<?php

namespace app\models;

use Yii;
use yii\base\Model;
use yii\data\ActiveDataProvider;
use app\models\Outgoing;

/**
 * OutgoingSearch represents the model behind the search form about `app\models\Outgoing`.
 */
class OutgoingSearch extends Outgoing
{
    public $username;
    public $email;
    public $phone;
    public $addrLine1;
    public $addrCountry;
    public $addrCity;
    public $addrZip;
    public $addrState;
    public $addrFirstName;
    public $addrLastName;

    /**
     * @inheritdoc
     */
    public function rules()
    {
        return [
            [['id', 'user_id', 'remove_invoices', 'security_tape', 'insurance'], 'integer'],
            [['addrLine1', 'addrCity', 'addrZip',
                'addrCountry', 'user_title', 'tracking', 'status', 'phone', 'mail', 'user_notes', 'operator_notes',
                'type', 'addrFirstName', 'addrLastName'], 'safe'],
            [['weight'], 'number'],
        ];
    }

    /**
     * @inheritdoc
     */
    public function scenarios()
    {
        return [
            'admin' => ['id', 'store_id', 'user_id', 'tracking', 'status', 'addrCity', 'addrZip', 'addrLine1', 'addrCountry'], // @TODO: add all fields to search!
            'store' => ['id', 'user_id', 'tracking', 'status', 'username', 'addrCity', 'addrLine1', 'addrCountry'],
            'customer' => ['id', 'tracking', 'status'],
            'api' => ['id', 'user_id'],
        ];
    }

    /**
     * Creates data provider instance with search query applied
     *
     * @param array $params
     *
     * @return ActiveDataProvider
     */
    public function customerSearch($params)
    {
        $query = Outgoing::find();
        $query->joinWith('address');

        $query->andWhere(['user_id' => Yii::$app->user->id]);

        $dataProvider = new ActiveDataProvider([
            'query' => $query,
            'sort' => ['defaultOrder' => ['id' => SORT_DESC]],
        ]);

        if (!($this->load($params) && $this->validate())) {
            return $dataProvider;
        }

        $query->andFilterWhere([
            'id' => $this->id,
        ]);

        $query
            ->andFilterWhere(['like', 'tracking', $this->tracking])
            ->andFilterWhere(['like', 'status', $this->status]);

        return $dataProvider;
    }


    public function adminSearch($params)
    {
        $query = Outgoing::find();
        $query->joinWith('user');
        $query->joinWith('address');


        $dataProvider = new ActiveDataProvider([
            'query' => $query,
            'sort' => ['defaultOrder' => ['id' => SORT_DESC]],
        ]);

        if (!($this->load($params) && $this->validate())) {
            return $dataProvider;
        }

        $query->andFilterWhere([
            'outgoing.id' => $this->id,
            'store_id' => $this->store_id,
            'weight' => $this->weight,
            'remove_invoices' => $this->remove_invoices,
            'security_tape' => $this->security_tape,
            'insurance' => $this->insurance,
        ]);

        $query->andFilterWhere(['like', 'address.line1', $this->addrLine1])
            ->andFilterWhere(['like', 'address.city', $this->addrCity])
            ->andFilterWhere(['like', 'address.state', $this->addrState])
            ->andFilterWhere(['like', 'address.zip', $this->addrZip])
            ->andFilterWhere(['like', 'address.country', $this->addrCountry])
            ->andFilterWhere(['like', 'address.phone', $this->phone])
            ->andFilterWhere(['like', 'address.email', $this->email])
            ->andFilterWhere(['like', 'user_title', $this->user_title])
            ->andFilterWhere(['like', 'tracking', $this->tracking])
            ->andFilterWhere(['like', 'outgoing.status', $this->status])
            ->andFilterWhere(['like', 'user_notes', $this->user_notes])
            ->andFilterWhere(['like', 'operator_notes', $this->operator_notes])
            ->andFilterWhere(['like', 'type', $this->type])
            ->andFilterWhere(['like', 'address.firstName', $this->addrFirstName])
            ->andFilterWhere(['like', 'address.lastName', $this->addrLastName]);

        return $dataProvider;
    }


    public function storeSearch($params)
    {
        $query = Outgoing::find();
        $query->joinWith('user');
        $query->joinWith('address');

        $query->andWhere(['outgoing.store_id' => Yii::$app->user->identity->store_id]);

        $dataProvider = new ActiveDataProvider([
            'query' => $query,
            'sort' => ['defaultOrder' => ['id' => SORT_DESC]],
        ]);

        if (!($this->load($params) && $this->validate())) {
            return $dataProvider;
        }

        $query->andFilterWhere([
            'outgoing.id' => $this->id,
            'user_id' => $this->user_id,
            'weight' => $this->weight,
            'remove_invoices' => $this->remove_invoices,
            'security_tape' => $this->security_tape,
            'insurance' => $this->insurance,
        ]);

        $query->andFilterWhere(['like', 'address.line1', $this->addrLine1])
            ->andFilterWhere(['like', 'address.city', $this->addrCity])
            ->andFilterWhere(['like', 'address.state', $this->addrState])
            ->andFilterWhere(['like', 'address.zip', $this->addrZip])
            ->andFilterWhere(['like', 'address.country', $this->addrCountry])
            ->andFilterWhere(['like', 'address.phone', $this->phone])
            ->andFilterWhere(['like', 'address.email', $this->email])
            ->andFilterWhere(['like', 'user_title', $this->user_title])
            ->andFilterWhere(['like', 'tracking', $this->tracking])
            ->andFilterWhere(['like', 'status', $this->status])
            ->andFilterWhere(['like', 'user_notes', $this->user_notes])
            ->andFilterWhere(['like', 'operator_notes', $this->operator_notes])
            ->andFilterWhere(['like', 'type', $this->type])
            ->andFilterWhere(['like', 'address.firstName', $this->addrFirstName])
            ->andFilterWhere(['like', 'address.lastName', $this->addrLastName])
            ->andFilterWhere(['like', 'user.username', $this->username]);

        return $dataProvider;
    }

    public function apiSearch($params)
    {
        $query = Outgoing::find();

        $dataProvider = new ActiveDataProvider([
            'query' => $query,
            'sort' => ['defaultOrder' => ['id' => SORT_DESC]],
        ]);

        if (!empty(Yii::$app->user->identity)) {
            $query->joinWith('user');
            $storeId = Yii::$app->user->identity->store_id;
            $query->andFilterWhere([
                'outgoing.store_id' => $storeId,
                'user.store_id' => $storeId,
            ]);
        }

        if (!empty($params['createdToTime'])) {
            $query->andWhere(['<', 'create_time', (int) $params['createdToTime']]);
        }

        if (!empty($params['createdFromTime'])) {
            $query->andWhere(['>', 'create_time', (int) $params['createdFromTime']]);
        }
        
        if (!($this->load($params, '') && $this->validate())) {
            return $dataProvider;
        }

        $query->andFilterWhere([
            'id' => $this->id,
            'user_id' => $this->user_id,
        ]);

        return $dataProvider;
    }

    public function formName()
    {
        return 'os';
    }
}
