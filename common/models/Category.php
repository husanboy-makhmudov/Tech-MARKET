<?php

namespace common\models;

use yii\behaviors\TimestampBehavior;
use yii\db\ActiveRecord;

class Category extends ActiveRecord
{

    const STATUS_ACTIVE = 1;
    const STATUS_INACTIVE = 0;
    public function behaviors()
    {
        return [
            TimestampBehavior::class,
        ];
    }
    public static function tableName()
    {
        return 'category';
    }

    public function rules()
    {
        return [
            [['name'], 'required'],
            [['parent_id','status'], 'integer'],
        ];
    }

    public function getChildren()
    {
        return $this->hasMany(self::class, ['parent_id' => 'id']);
    }

    public function getParent()
    {
        return $this->hasOne(self::class, ['id' => 'parent_id']);
    }

    public static function getMainCategories()
    {
        return self::find()
            ->where(['parent_id' => null, 'status' => 1])
            ->all();
    }

    public static function getSubCategories($parentId)
    {
        return self::find()
            ->where(['parent_id' => $parentId, 'status' => 1])
            ->all();
    }

}