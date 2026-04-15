<?php

namespace app\models;

use Yii;
use yii\base\Model;
use yii\data\ActiveDataProvider;
use app\models\Invoice;

/**
 * InvoiceSearch represents the model behind the search form about `app\models\Invoice`.
 */
class InvoiceSearch extends Invoice
{
    /**
     * @inheritdoc
     */
    public function rules()
    {
        return [
            [['id', 'createTime', 'updateTime', 'operatorId', 'outgoingId'], 'integer'],
            [['dimensions'], 'safe'],
            [['shipping', 'packing', 'materials', 'consolidation', 'specRequests', 'securityTape', 'insurance', 'storage', 'other', 'total', 'weight'], 'number'],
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
        $query = Invoice::find();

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
            'id' => $this->id,
            'createTime' => $this->createTime,
            'updateTime' => $this->updateTime,
            'shipping' => $this->shipping,
            'packing' => $this->packing,
            'materials' => $this->materials,
            'consolidation' => $this->consolidation,
            'specRequests' => $this->specRequests,
            'securityTape' => $this->securityTape,
            'insurance' => $this->insurance,
            'storage' => $this->storage,
            'other' => $this->other,
            'total' => $this->total,
            'weight' => $this->weight,
            'operatorId' => $this->operatorId,
            'outgoingId' => $this->outgoingId,
        ]);

        $query->andFilterWhere(['like', 'dimensions', $this->dimensions]);

        return $dataProvider;
    }
}
