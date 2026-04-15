<?php

namespace app\models\admin;

use Yii;
use yii\base\Model;
use yii\data\ActiveDataProvider;
use app\models\Hub;

/**
 * HubSearch represents the model behind the search form about `app\models\Hub`.
 */
class HubSearch extends Hub
{
    /**
     * @inheritdoc
     */
    public function rules()
    {
        return [
            [['id', 'pickup', 'consolidation'], 'integer'],
            [['name', 'code', 'addr_city', 'addr_zip', 'addr_state', 'addr_country'], 'safe'],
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
        $query = Hub::find();

        $dataProvider = new ActiveDataProvider([
            'query' => $query,
        ]);

        if (!($this->load($params) && $this->validate())) {
            return $dataProvider;
        }

        $query->andFilterWhere([
            'id' => $this->id,
            'pickup' => $this->pickup,
            'consolidation' => $this->consolidation,
        ]);

        $query->andFilterWhere(['like', 'name', $this->name])
            ->andFilterWhere(['like', 'code', $this->code])
            ->andFilterWhere(['like', 'addr_city', $this->addr_city])
            ->andFilterWhere(['like', 'addr_zip', $this->addr_zip])
            ->andFilterWhere(['like', 'addr_state', $this->addr_state])
            ->andFilterWhere(['like', 'addr_country', $this->addr_country]);

        return $dataProvider;
    }
}
