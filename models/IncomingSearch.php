<?php

namespace app\models;

use Yii;
use yii\base\Model;
use yii\data\ActiveDataProvider;
use app\models\Incoming;

/**
 * IncomingSearch represents the model behind the search form about `app\models\Incoming`.
 */
class IncomingSearch extends Incoming
{
    public $username;
    public $email;

    /**
     * @inheritdoc
     */
    public function rules()
    {
        return [
            [['id', 'user_id', 'outgoing_id', 'create_time', 'update_time', 'store_id'], 'integer'],
            [['status', 'tracking', 'shop', 'op_notes', 'username'], 'safe'],
            [['weight'], 'number'],
        ];
    }

    /**
     * @inheritdoc
     */
    public function scenarios()
    {
        return [
            'admin' => ['id', 'status', 'tracking', 'shop', 'user_id', 'store_id', 'username',],
            'store' => ['id', 'status', 'tracking', 'shop', 'user_id', 'username'],
            'customer' => ['id', 'status', 'tracking', 'shop'],
            'api' => ['id', 'status', 'tracking', 'shop', 'user_id'],
        ];
    }

    public function init()
    {
        if (empty($this->status)) {
            $this->status = Incoming::STATUS_STOCK;
        }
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
        $query = Incoming::find();

        $query->andWhere(['user_id' => Yii::$app->user->id]);

        $dataProvider = new ActiveDataProvider([
            'query' => $query,
            'sort' => ['defaultOrder' => ['id' => SORT_DESC]],
        ]);

        if (!($this->load($params) && $this->validate())) {
            $query->andWhere(['incoming.status' => Incoming::STATUS_STOCK]);
            return $dataProvider;
        }

        $query
            ->andFilterWhere([
                'status' => $this->status,
            ])
            ->andFilterWhere(['like', 'tracking', $this->tracking])
            ->andFilterWhere(['like', 'shop', $this->shop])
        ;

        return $dataProvider;
    }

    public function storeSearch($params)
    {
        $query = Incoming::find();
        $query->joinWith('user');

        $query->andWhere(['incoming.store_id' => Yii::$app->user->identity->store_id]);

        $dataProvider = new ActiveDataProvider([
            'query' => $query,
            'sort' => ['defaultOrder' => ['id' => SORT_DESC]],
        ]);

        if (!($this->load($params) && $this->validate())) {
            $query->andWhere(['incoming.status' => Incoming::STATUS_STOCK]);
            return $dataProvider;
        }

        $query
            ->andFilterWhere([
                'incoming.id' => $this->id,
                'weight' => $this->weight,
                'user_id' => $this->user_id,
            ])
            ->andFilterWhere(['like', 'incoming.status', $this->status])
            ->andFilterWhere(['like', 'tracking', $this->tracking])
            ->andFilterWhere(['like', 'shop', $this->shop])
            ->andFilterWhere(['like', 'op_notes', $this->op_notes])
            ->andFilterWhere(['like', 'user.username', $this->username])
        ;

        return $dataProvider;
    }

    public function apiSearch($params)
    {
        $query = Incoming::find();

        if (!empty(Yii::$app->user->identity)) {
            $query->andWhere(['store_id' => Yii::$app->user->identity->store_id]);
        }

        if (!empty($params['createdToTime'])) {
            $query->andWhere(['<', 'create_time', (int) $params['createdToTime']]);
        }

        if (!empty($params['createdFromTime'])) {
            $query->andWhere(['>', 'create_time', (int) $params['createdFromTime']]);
        }

        $dataProvider = new ActiveDataProvider([
            'query' => $query,
            'sort' => ['defaultOrder' => ['id' => SORT_DESC]],
        ]);

        if (!($this->load($params, '') && $this->validate())) {
            return $dataProvider;
        }

        $query
            ->andFilterWhere([
                'id' => $this->id,
                'weight' => $this->weight,
                'user_id' => $this->user_id,
            ])
            ->andFilterWhere(['like', 'status', $this->status])
            ->andFilterWhere(['like', 'tracking', $this->tracking])
            ->andFilterWhere(['like', 'shop', $this->shop])
            ->andFilterWhere(['like', 'op_notes', $this->op_notes])
        ;

        return $dataProvider;
    }

    public function adminSearch($params)
    {
        $query = Incoming::find();
        $query->joinWith('user');

        $dataProvider = new ActiveDataProvider([
            'query' => $query,
            'sort' => ['defaultOrder' => ['id' => SORT_DESC]],
        ]);

        if (!($this->load($params) && $this->validate())) {
            $query->andWhere(['incoming.status' => Incoming::STATUS_STOCK]);
            return $dataProvider;
        }

        $query
            ->andFilterWhere([
                'incoming.id' => $this->id,
                'weight' => $this->weight,
                'user_id' => $this->user_id,
                'outgoing_id' => $this->outgoing_id,
                'create_time' => $this->create_time,
                'update_time' => $this->update_time,
                'store_id' => $this->store_id,
            ])
            ->andFilterWhere(['like', 'incoming.status', $this->status])
            ->andFilterWhere(['like', 'tracking', $this->tracking])
            ->andFilterWhere(['like', 'user.username', $this->username])
            ->andFilterWhere(['like', 'shop', $this->shop])
            ->andFilterWhere(['like', 'op_notes', $this->op_notes])
        ;

        return $dataProvider;
    }

    public function formName()
    {
        return 'is';
    }
}
