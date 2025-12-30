<?php

namespace frontend\models;

use common\models\Product;
use yii\base\Model;
use yii\data\ActiveDataProvider;

class ProductSearch extends Model
{
    public $name;
    public $category_id;
    public $price_from;
    public $price_to;

    public function rules()
    {
        return [
            [['name'],'safe'],
            [['category_id'],'integer'],
            [['price_from','price_to'],'number'],
        ];
    }

    public function search($params)
    {
        $query = Product::find()
        ->where(['status' => Product::STATUS_ACTIVE]);

        $dataProvider = new ActiveDataProvider([
            'query' => $query,
            'pagination' => [
                'pageSize' => 12,
            ],
            'sort' => [
                'defaultOrder' => ['id' => SORT_DESC],
                'attributes' => ['price','id']
            ],
        ]);

        $this->load($params);
        if (!$this->validate()) {
            return $dataProvider;
        }
        if (!empty($this->name)) {
            $query->andFilterWhere(['like', 'name', $this->name]);
        }

        if (!empty($this->category_id)) {
            $query->andWhere(['category_id' => $this->category_id]);
        }

        if (!empty($this->price_from)) {
            $query->andWhere(['>=', 'price', $this->price_from]);
        }

        if (!empty($this->price_to)) {
            $query->andWhere(['<=', 'price', $this->price_to]);
        }

        return $dataProvider;
    }
}