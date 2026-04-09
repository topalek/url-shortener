<?php

return [
    'class'    => 'yii\db\Connection',
    'dsn'      => 'mysql:host=db;dbname=shortener',
    'username' => 'shortener',
    'password' => 'shortener',
    'charset'  => 'utf8',
    
    // Schema cache options (for production environment)
    //'enableSchemaCache' => true,
    //'schemaCacheDuration' => 60,
    //'schemaCache' => 'cache',
];
