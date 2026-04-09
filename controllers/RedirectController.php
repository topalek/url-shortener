<?php

namespace app\controllers;

use app\models\ShortUrl;
use app\models\ShortUrlLog;
use Yii;
use yii\web\Controller;
use yii\web\NotFoundHttpException;

class RedirectController extends Controller
{
    
    public function actionIndex($code)
    {
        $model = ShortUrl::findOne(['short_code' => $code]);
        
        if (!$model) {
            throw new NotFoundHttpException();
        }
        
        // логируем
        $log = new ShortUrlLog();
        $log->short_url_id = $model->id;
        $log->ip = Yii::$app->request->userIP;
        $log->created_at = time();
        $log->save();
        
        // увеличиваем счетчик
        $model->updateCounters(['click_count' => 1]);
        
        return $this->redirect($model->original_url);
    }
}
