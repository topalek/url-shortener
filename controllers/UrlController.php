<?php

namespace app\controllers;

use app\models\ShortUrl;
use app\services\UrlService;
use Endroid\QrCode\Builder\Builder;
use Endroid\QrCode\Encoding\Encoding;
use Endroid\QrCode\ErrorCorrectionLevel;
use Endroid\QrCode\RoundBlockSizeMode;
use Endroid\QrCode\Writer\PngWriter;
use Yii;
use yii\filters\VerbFilter;
use yii\helpers\Url;
use yii\web\Controller;
use yii\web\Response;

class UrlController extends Controller
{
    public function behaviors(): array
    {
        return [
            'verbs' => [
                'class' => VerbFilter::class,
                'actions' => [
                    'generate' => ['post'],
                ],
            ],
        ];
    }
    
    public function actionGenerate(): array
    {
        Yii::$app->response->format = Response::FORMAT_JSON;
        
        $model = new ShortUrl();
        
        if ($model->load(Yii::$app->request->post(), '') && $model->validate()) {
            if (!UrlService::isUrlAvailable($model->original_url)) {
                return ['error' => 'Данный URL не доступен'];
            }
            $model->created_at = time();
            $model->short_code = self::generateCode();
            $url = Url::to(['/r/' . $model->short_code], true);
            
            $model->save();
            
            return [
                'success'   => true,
                'short_url' => $url,
                'qr'        => $this->getCode($url),
            ];
        }
        
        return ['error' => $model->getFirstError('original_url')];
    }
    
    public static function generateCode($length = 6): string
    {
        return substr(str_shuffle('0123456789abcdefghijklmnopqrstuvwxyzABCDEFGHIJKLMNOPQRSTUVWXYZ'), 0, $length);
    }
    
    private function getCode(string $url): string
    {
        $builder = new Builder(
            writer              : new PngWriter(),
            writerOptions       : [],
            validateResult      : false,
            data                : $url,
            encoding            : new Encoding('UTF-8'),
            errorCorrectionLevel: ErrorCorrectionLevel::High,
            size                : 300,
            margin              : 10,
            roundBlockSizeMode  : RoundBlockSizeMode::Margin,
        );
        
        $result = $builder->build();
        
        return base64_encode($result->getString());
    }
}
