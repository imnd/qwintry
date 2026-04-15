<?php

namespace app\models;

use Yii;
use yii\base\Model;
use yii\data\ActiveDataProvider;
use app\models\SpecRequest;

/**
 * SpecRequestSearch represents the model behind the search form about `app\models\SpecRequest`.
 */
class SpecRequestSearch extends SpecRequest
{
    /**
     * @inheritdoc
     */
    public function rules()
    {
        return [
            [['id', 'relatedId', 'handling', 'charge', 'operatorId', 'authorId', 'store_id'], 'integer'],
            [['customerNotes', 'relatedType', 'status', 'notes', 'type'], 'safe'],
        ];
    }

    /**
     * @inheritdoc
     */
    public function scenarios()
    {
        return [
            'admin' => ['id', 'relatedId', 'relatedType', 'authorId', 'store_id', 'operatorId', 'status', 'type'],
            'default' => ['relatedId', 'relatedType', 'status', 'customerNotes'],
        ];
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
        $query = SpecRequest::find();

        $dataProvider = new ActiveDataProvider([
            'query' => $query,
        ]);

        $this->load($params);

        if (!$this->validate()) {
            // uncomment the following line if you do not want to any records when validation fails
            // $query->where('0=1');
            return $dataProvider;
        }

        $query->andFilterWhere([
            'relatedId' => $this->relatedId,
        ]);

        if (!empty($this->type)) {
            $query->andFilterWhere(['type' => $this->type]);
        }

        if (!empty($this->relatedType)) {
            $query->andFilterWhere(['relatedType' => $this->relatedType]);
        }

        $query->andFilterWhere(['customerNotes' => $this->customerNotes])
            ->andFilterWhere(['status' => $this->status])
            ->andFilterWhere(['notes' => $this->notes]);

        return $dataProvider;
    }

    /**
     * Creates data provider instance with search query applied for "admin"  scenario
     *
     * @param array $params
     *
     * @return ActiveDataProvider
     */
    public function adminSearch($params)
    {
        $query = SpecRequest::find();
        $query->joinWith('store');

        $dataProvider = new ActiveDataProvider([
            'query' => $query,
        ]);

        $this->load($params);

        if (!$this->validate()) {
            return $dataProvider;
        }

        $query->andFilterWhere([
            'id' => $this->id,
            'handling' => $this->handling,
            'charge' => $this->charge,
            'operatorId' => $this->operatorId,
        ]);

        if (!empty($this->authorId)) {
            $query->andFilterWhere(['authorId' => $this->authorId]);
        }

        if (!empty($this->store_id)) {
            $query->andFilterWhere(['store_id' => $this->store_id]);
        }

        if (!empty($this->type)) {
            $query->andFilterWhere(['type' => $this->type]);
        }

        if (!empty($this->relatedType)) {
            $query->andFilterWhere(['relatedType' => $this->relatedType, 'relatedId' => $this->relatedId]);
        }

        if (!empty($this->status)) {
            $query->andFilterWhere(['status' => $this->status]);
        }

        $query->andFilterWhere(['customerNotes' => $this->customerNotes])
            ->andFilterWhere(['notes' => $this->notes]);

        return $dataProvider;
    }
}
