<?php
// Copy to config.php and adjust. Keep config.php outside public version control.
return [
    'db' => ['host'=>'127.0.0.1','name'=>'api_testlab','user'=>'root','pass'=>'','charset'=>'utf8mb4'],
    'app' => ['name'=>'API TestLab','local_only'=>true,'owner_password'=>'', 'allowed_domains'=>['api.open-meteo.com','api.openweathermap.org','randomuser.me','restcountries.com','dummyjson.com','jsonplaceholder.typicode.com','api.github.com','open.er-api.com'],
              'timeout'=>30,'rate_limit'=>30,'response_limit'=>10485760,'upload_limit'=>5242880],
];
