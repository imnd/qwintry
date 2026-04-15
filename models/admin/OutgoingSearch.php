<?php

namespace app\models\admin;

use Yii;
use yii\base\Model;
use yii\data\ActiveDataProvider;
use app\models\Outgoing;

/**
 * OutgoingSearch represents the model behind the search form about `app\models\Outgoing`.
 */
class OutgoingSearch extends Outgoing
{
    /**
     * @inheritdoc
     */
    public function rules()
    {
        return [
            [['id', 'user_id', 'remove_invoices', 'security_tape', 'insurance'], 'integer'],
            [['addr_line1', 'addr_line2', 'addr_city', 'addr_state', 'addr_zip', 'addr_country', 'user_title', 'tracking', 'status', 'phone', 'mail', 'user_notes', 'operator_notes', 'type', 'first_name', 'last_name', 'first_name_rus', 'last_name_rus', 'patronymic_rus'], 'safe'],
            [['weight'], 'number'],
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
        $query = Outgoing::find()->joinWith('user');

        $dataProvider = new ActiveDataProvider([
            'query' => $query,
        ]);

        if (!($this->load($params) && $this->validate())) {
            return $dataProvider;
        }

        $query->andFilterWhere([
            'id' => $this->id,
            'user_id' => $this->user_id,
            'weight' => $this->weight,
            'remove_invoices' => $this->remove_invoices,
            'security_tape' => $this->security_tape,
            'insurance' => $this->insurance,
        ]);

        $query->andFilterWhere(['like', 'addr_line1', $this->addr_line1])
            ->andFilterWhere(['like', 'addr_line2', $this->addr_line2])
            ->andFilterWhere(['like', 'addr_city', $this->addr_city])
            ->andFilterWhere(['like', 'addr_state', $this->addr_state])
            ->andFilterWhere(['like', 'addr_zip', $this->addr_zip])
            ->andFilterWhere(['like', 'addr_country', $this->addr_country])
            ->andFilterWhere(['like', 'user_title', $this->user_title])
            ->andFilterWhere(['like', 'tracking', $this->tracking])
            ->andFilterWhere(['like', 'status', $this->status])
            ->andFilterWhere(['like', 'phone', $this->phone])
            ->andFilterWhere(['like', 'mail', $this->mail])
            ->andFilterWhere(['like', 'user_notes', $this->user_notes])
            ->andFilterWhere(['like', 'operator_notes', $this->operator_notes])
            ->andFilterWhere(['like', 'type', $this->type])
            ->andFilterWhere(['like', 'first_name', $this->first_name])
            ->andFilterWhere(['like', 'last_name', $this->last_name])
            ->andFilterWhere(['like', 'first_name_rus', $this->first_name_rus])
            ->andFilterWhere(['like', 'last_name_rus', $this->last_name_rus])
            ->andFilterWhere(['like', 'patronymic_rus', $this->patronymic_rus]);

        return $dataProvider;
    }
}
