<?php

use App\Kernel;
use App\RequestFactory;

require_once dirname(__DIR__) . '/vendor/autoload.php';

$response = (new Kernel())->handle((new RequestFactory())->createRequest());

$response->send();
