<?php

namespace app\models\admin;

use Yii;
use yii\base\Model;
use yii\data\ActiveDataProvider;
use app\models\admin\PickJob;

/**
 * PickJobSearch represents the model behind the search form about `app\models\admin\PickJob`.
 */
class PickJobSearch extends PickJob
{
    /**
     * @inheritdoc
     */
    public function rules()
    {
        return [
            [['id', 'pickerId', 'createTime', 'completed'], 'integer'],
            [['type'], 'safe'],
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
        $query = PickJob::find();

        $dataProvider = new ActiveDataProvider([
            'query' => $query,
        ]);

        if (!($this->load($params) && $this->validate())) {
            return $dataProvider;
        }

        $query->andFilterWhere([
            'id' => $this->id,
            'pickerId' => $this->pickerId,
            'createTime' => $this->createTime,
            'completed' => $this->completed,
        ]);

        $query->andFilterWhere(['like', 'type', $this->type]);

        return $dataProvider;
    }
}
