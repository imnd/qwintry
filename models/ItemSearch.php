<?php

namespace app\models;

use Yii;
use yii\base\Model;
use yii\data\ActiveDataProvider;
use app\models\Item;

/**
 * ItemSearch represents the model behind the search form about `app\models\Item`.
 */
class ItemSearch extends Item
{
    public $ownerId;
    public $ownerType;

    /**
     * @inheritdoc
     */
    public function rules()
    {
        return [
            [['id'], 'integer'],
            [['descr', 'descrLocal', 'url'], 'safe'],
            [['totalValue', 'totalWeight'], 'number'],
            [['ownerId', 'ownerType'], 'safe'],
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
        $query = Item::find();
        $query->joinWith(['declaration']);

        $dataProvider = new ActiveDataProvider(compact('query'));

        if (!($this->load($params) && $this->validate())) {
            return $dataProvider;
        }

        $query
            ->andFilterWhere([
                'id' => $this->id,
                'totalValue' => $this->totalValue,
                'totalWeight' => $this->totalWeight,
                'declaration.ownerId' => $this->ownerId,
                'declaration.ownerType' => $this->ownerType
            ])
            ->andFilterWhere(['like', 'descr', $this->descr])
            ->andFilterWhere(['like', 'descrLocal', $this->descrLocal])
            ->andFilterWhere(['like', 'url', $this->url])
        ;

        return $dataProvider;
    }
}
