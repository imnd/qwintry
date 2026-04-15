<?php

namespace app\models;

use Yii;
use yii\base\Model;
use yii\data\ActiveDataProvider;
use app\models\ExpectedIncoming;

/**
 * ExpectedIncomingSearch represents the model behind the search form about `app\models\ExpectedIncoming`.
 */
class ExpectedIncomingSearch extends ExpectedIncoming
{
    public $username;

    public $email;

    /**
     * @inheritdoc
     */
    public function rules()
    {
        return [
            [['id', 'user_id', 'create_time', 'update_time', 'store_id'], 'integer'],
            [['tracking', 'shop'], 'safe'],
            [['email'], 'email'],
            [['processed'], 'boolean'],
        ];
    }

    /**
     * @inheritdoc
     */
    public function scenarios()
    {

        return [
            'admin' => ['id', 'tracking', 'shop', 'user_id', 'store_id'],
            'store' => ['id', 'tracking', 'shop', 'user_id', 'received', 'username', 'email'],
            'customer' => ['tracking', 'shop'],
            'api' => ['id', 'tracking', 'shop', 'user_id', 'received', 'username', 'email', 'processed'],
        ];
    }

    /**
     * Creates data provider instance with search query applied
     *
     * @param array $params
     *
     * @return ActiveDataProvider
     */
    public function adminSearch($params)
    {
        $query = ExpectedIncoming::find();
        $query->joinWith('incoming');
        $query->joinWith('store');


        $dataProvider = new ActiveDataProvider([
            'query' => $query,
            'sort' => ['defaultOrder' => ['id' => SORT_DESC]],
        ]);

        if (!($this->load($params) && $this->validate())) {
            return $dataProvider;
        }

        $query
            ->andFilterWhere([
                'expected_incoming.id' => $this->id,
                'user_id' => $this->user_id,
                'create_time' => $this->create_time,
                'update_time' => $this->update_time,
                'store_id' => $this->store_id,
            ])
            ->andFilterWhere(['like', 'tracking', $this->tracking])
            ->andFilterWhere(['like', 'shop', $this->shop])
        ;

        return $dataProvider;
    }

    public function storeSearch($params)
    {
        $query = ExpectedIncoming::find();

        $query->andWhere(['expected_incoming.store_id' => Yii::$app->user->identity->store_id]);

        $dataProvider = new ActiveDataProvider([
            'query' => $query,
            'sort' => ['defaultOrder' => ['id' => SORT_DESC]],
        ]);

        if (!($this->load($params) && $this->validate())) {
            return $dataProvider;
        }

        $query->joinWith('user');

        $query
            ->andFilterWhere([
                'expected_incoming.id' => $this->id,
                'user_id' => $this->user_id,
                'create_time' => $this->create_time,
                'update_time' => $this->update_time,
                'received' => $this->received
            ])
            ->andFilterWhere(['like', 'tracking', $this->tracking])
            ->andFilterWhere(['like', 'shop', $this->shop])
            ->andFilterWhere(['like', 'user.username', $this->username])
            ->andFilterWhere(['like', 'user.email', $this->email])
        ;

        return $dataProvider;
    }

    public function apiSearch($params)
    {
        $query = ExpectedIncoming::find();

        $dataProvider = new ActiveDataProvider([
            'query' => $query,
            'sort' => ['defaultOrder' => ['id' => SORT_DESC]],
        ]);

        if (!empty(Yii::$app->user->identity)) {
            $query->andWhere(['expected_incoming.store_id' => Yii::$app->user->identity->store_id]);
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

        $query->joinWith('user');

        $query
            ->andFilterWhere([
                'id' => $this->id,
                'user_id' => $this->user_id,
                'create_time' => $this->create_time,
                'update_time' => $this->update_time,
                'received' => $this->received,
                'processed' => $this->processed,
            ])
            ->andFilterWhere(['like', 'tracking', $this->tracking])
            ->andFilterWhere(['like', 'shop', $this->shop])
            ->andFilterWhere(['like', 'user.username', $this->username])
            ->andFilterWhere(['like', 'user.email', $this->email])
        ;

        return $dataProvider;
    }

    public function customerSearch($params)
    {
        $query = ExpectedIncoming::find();

        $query->andWhere(['user_id' => Yii::$app->user->id]);

        $dataProvider = new ActiveDataProvider([
            'query' => $query,
            'sort' => ['defaultOrder' => ['id' => SORT_DESC]],
        ]);

        if (!($this->load($params) && $this->validate())) {
            return $dataProvider;
        }

        $query
            ->andFilterWhere([
                'id' => $this->id,
            ])
            ->andFilterWhere(['like', 'tracking', $this->tracking])
            ->andFilterWhere(['like', 'shop', $this->shop])
        ;

        return $dataProvider;
    }

    public function formName()
    {
        return 's';
    }
}
