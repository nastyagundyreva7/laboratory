<?php
declare(strict_types=1);
use Symfony\Component\Routing\Loader\Configurator\RoutingConfigurator;
return static function (RoutingConfigurator $routes): void {
    $routes->add('api_info_php_config', '/api/info')->controller([App\Controller\HomeController::class, 'health'])->methods(['GET']);
};
