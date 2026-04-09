<?php

namespace app\models;

use yii\db\ActiveRecord;

/**
 * @property int $id
 * @property string $original_url
 * @property string $short_code
 * @property int $click_count
 * @property int $created_at
 */
class ShortUrl extends ActiveRecord
{
    
    public static function tableName(): string
    {
        return '{{%short_url}}';
    }
    
    public function rules(): array
    {
        return [
            [['original_url'], 'required'],
            [['original_url'], 'url', 'validSchemes' => ['http', 'https']],
            [['short_code'],'string'],
            [['click_count','created_at'], 'integer'],
        ];
    }
}
