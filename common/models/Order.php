<?php

namespace common\models;

use yii\behaviors\TimestampBehavior;
use yii\db\ActiveRecord;

class Order extends ActiveRecord
{
    const STATUS_NEW = 0;
    const STATUS_PAID = 1;
    const STATUS_CANCELLED = 2;
    const STATUS_DELIVERED = 3;

    public static function tableName()
    {
        return 'order';
    }

    public static function getStatusList()
    {
        return [
            self::STATUS_NEW => 'Yangi',
            self::STATUS_PAID => "To'langan",
            self::STATUS_CANCELLED => 'Bekor qilingan',
            self::STATUS_DELIVERED => 'Yetkazildi'
        ];
    }

    public function getStatusLabel()
    {
        return  match($this->status){
            self::STATUS_NEW => 'Yangi',
            self::STATUS_PAID => "To'langan",
            self::STATUS_CANCELLED => 'Bekor qilingan',
            self::STATUS_DELIVERED => 'Yetkazildi',
            default => 'Nomalum',
        };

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
            [['fullname','phone','address'], 'required'],
            [['fullname','phone','address'], 'string'],
            [['status','user_id'], 'integer'],
            [['total_price'], 'number'],
        ];
    }

    public function getItems()
    {
        return $this->hasMany(OrderItem::class,['order_id'=>'id']);
    }

    public function getItem()
    {
        return $this->hasOne(OrderItem::class,['order_id'=>'id']);
    }
}