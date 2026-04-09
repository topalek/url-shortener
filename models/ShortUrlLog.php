<?php

namespace app\models;

use yii\db\ActiveRecord;


/**
 * @property int $id
 * @property int $short_url_id
 * @property string $ip
 * @property int $created_at
 */

class ShortUrlLog extends ActiveRecord
{
    public function rules(): array
    {
        return [
            [['ip'],'string'],
            [['short_url_id','created_at'], 'integer'],
        ];
    }
}
