<?php

namespace common\models;

use yii\behaviors\TimestampBehavior;
use yii\db\ActiveRecord;

class Product extends ActiveRecord
{

    public $parent_category;
    public $imageFile;

    const STATUS_ACTIVE = 1;
    const STATUS_INACTIVE = 0;

    const HOMEPAGE_YES = 1;
    const HOMEPAGE_NO = 0;

    public function afterFind()
    {
        parent::afterFind();

        if ($this->category && $this->category->parent_id) {
            $this->parent_category = $this->category->parent_id;
        }
    }
    public static function tableName()
    {
        return 'product';
    }

    public function behaviors()
    {
        return [
            TimestampBehavior::class,
        ];
    }

    public function rules()
    {
        return [
            [['name','price','category_id'], 'required'],
            [['price','old_price'], 'number'],
            [['category_id','status'], 'integer'],
            [['description','name',], 'string'],
            [['parent_category'], 'safe'],
            [['is_homepage'], 'boolean'],
            [['is_homepage'], 'default', 'value' => self::HOMEPAGE_NO],
            [['imageFile'], 'file',
                'skipOnEmpty' => true,
                'extensions' => 'png, jpg, jpeg, webp',
                'maxSize' => 1024 * 1024 * 2,
            ],
        ];
    }

    public function getCategory()
    {
        return $this->hasOne(Category::class, ['id' => 'category_id']);
    }

    public function isFavorite()
    {
        if (\Yii::$app->user->isGuest) return false;

        return  Favorite::find()
            ->where([
                'user_id' => \Yii::$app->user->id,
                'product_id' => $this->id,
            ])->exists();
    }
}