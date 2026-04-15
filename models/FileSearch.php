<?php

namespace app\models;

use Yii;
use yii\base\Model;
use yii\data\ActiveDataProvider;
use app\models\File;

/**
 * FileSearch represents the model behind the search form about `app\models\File`.
 */
class FileSearch extends File
{
    /**
     * @inheritdoc
     */
    public function rules()
    {
        return [
            [['id', 'relatedId'], 'integer'],
            [['filepath', 'extension', 'role', 'note', 'storage'], 'safe'],
        ];
    }

    /**
     * @inheritdoc
     */
    public function scenarios()
    {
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
        $query = File::find();

        $dataProvider = new ActiveDataProvider([
            'query' => $query,
        ]);

        if (!($this->load($params) && $this->validate())) {
            return $dataProvider;
        }

        $query->andFilterWhere([
            'id' => $this->id,
            'relatedId' => $this->relatedId,
        ]);

        $query->andFilterWhere(['like', 'filepath', $this->filepath])
            ->andFilterWhere(['like', 'extension', $this->extension])
            ->andFilterWhere(['like', 'role', $this->role])
            ->andFilterWhere(['like', 'note', $this->note])
            ->andFilterWhere(['like', 'storage', $this->storage]);

        return $dataProvider;
    }
}
