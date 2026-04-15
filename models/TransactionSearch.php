<?php

namespace app\models;

use Yii;
use yii\base\Model;
use yii\data\ActiveDataProvider;
use app\models\Transaction;

/**
 * TransactionSearch represents the model behind the search form about `app\models\Transaction`.
 */
class TransactionSearch extends Transaction
{
    /**
     * @inheritdoc
     */
    public function rules()
    {
        return [
            [['id', 'user_id', 'store_id', 'outgoing_id', 'create_time'], 'integer'],
            [['note', 'ip'], 'safe'],
            [['amount', 'result'], 'number'],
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
        $query = Transaction::find();

        $query->andWhere(['user_id' => Yii::$app->user->id]);
        $query->andWhere(['transaction.store_id' => Yii::$app->user->identity->store_id]);

        $dataProvider = new ActiveDataProvider([
            'query' => $query,
        ]);

        if (!($this->load($params) && $this->validate())) {
            return $dataProvider;
        }

        $query->andFilterWhere([
            'id' => $this->id,
            'amount' => $this->amount,
            'result' => $this->result,
            'outgoing_id' => $this->outgoing_id,
            'create_time' => $this->create_time,
        ]);

        $query
            ->andFilterWhere(['like', 'note', $this->note])
            ->andFilterWhere(['like', 'ip', $this->ip]);

        return $dataProvider;
    }

    public function storeSearch($params)
    {
        $query = Transaction::find();
        $query->andWhere(['transaction.store_id' => Yii::$app->user->identity->store_id]);
        $query->joinWith('user');

        $dataProvider = new ActiveDataProvider([
            'query' => $query,
            'sort' => ['defaultOrder' => ['id' => 'DESC']],
            'pagination' => ['pageSize' => 100]
        ]);

        if (!($this->load($params) && $this->validate())) {
            return $dataProvider;
        }

        $query
            ->andFilterWhere([
                'id' => $this->id,
                'user_id' => $this->user_id,
                'amount' => $this->amount,
                'result' => $this->result,
                'outgoing_id' => $this->outgoing_id,
                'create_time' => $this->create_time,
            ])
            ->andFilterWhere(['like', 'note', $this->note])
            ->andFilterWhere(['like', 'ip', $this->ip]);

        return $dataProvider;
    }

    public function adminSearch($params)
    {
        $query = Transaction::find();

        $dataProvider = new ActiveDataProvider([
            'query' => $query,
            'sort' => ['defaultOrder' => ['id' => 'DESC']],
            'pagination' => ['pageSizeLimit' => 100]
        ]);

        if (!($this->load($params) && $this->validate())) {
            return $dataProvider;
        }

        $query
            ->andFilterWhere([
                'id' => $this->id,
                'user_id' => $this->user_id,
                'store_id' => $this->store_id,
                'amount' => $this->amount,
                'result' => $this->result,
                'outgoing_id' => $this->outgoing_id,
                'create_time' => $this->create_time,
            ])
            ->andFilterWhere(['like', 'note', $this->note])
            ->andFilterWhere(['like', 'ip', $this->ip])
        ;

        return $dataProvider;
    }

    /**
     * @inheritdoc
     */
    public function scenarios()
    {
        return [
            'admin' => ['user_id', 'store_id', 'outgoing_id', 'note'],
            'store' => ['user_id', 'outgoing_id'],
            'customer' => ['outgoing_id'],
            //'api' => ['status', 'tracking', 'shop', 'user_id'],
        ];
    }

    public function formName()
    {
        return 'ts';
    }
}
