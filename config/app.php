<?php
return [
'name'=>env('APP_NAME','Omkar Fire & Safety Solution'),'env'=>env('APP_ENV','production'),'debug'=>(bool)env('APP_DEBUG',false),
'url'=>env('APP_URL','http://localhost'),'timezone'=>'Asia/Kolkata','locale'=>'en','fallback_locale'=>'en','faker_locale'=>'en_IN',
'key'=>env('APP_KEY'),'cipher'=>'AES-256-CBC','previous_keys'=>array_filter(explode(',',env('APP_PREVIOUS_KEYS',''))),
];
