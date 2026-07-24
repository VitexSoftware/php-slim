<?php

declare(strict_types=1);

require_once '/usr/share/php/FastRoute/autoload.php';
require_once '/usr/share/php/Psr/Container/autoload.php';
require_once '/usr/share/php/Psr/Http/Message/autoload.php';
require_once '/usr/share/php/Psr/Http/Message/factory-autoload.php';
require_once '/usr/share/php/Psr/Log/autoload.php';

spl_autoload_register(
    function (string $class): void {
        static $classes = null;
        if ($classes === null) {
            $classes = [
                'Slim\App' => '/App.php',
                'Slim\CallableResolver' => '/CallableResolver.php',
                'Slim\Logger' => '/Logger.php',
                'Slim\MiddlewareDispatcher' => '/MiddlewareDispatcher.php',
                'Slim\ResponseEmitter' => '/ResponseEmitter.php',
                'Slim\Error\AbstractErrorRenderer' => '/Error/AbstractErrorRenderer.php',
                'Slim\Error\Renderers\HtmlErrorRenderer' => '/Error/Renderers/HtmlErrorRenderer.php',
                'Slim\Error\Renderers\JsonErrorRenderer' => '/Error/Renderers/JsonErrorRenderer.php',
                'Slim\Error\Renderers\PlainTextErrorRenderer' => '/Error/Renderers/PlainTextErrorRenderer.php',
                'Slim\Error\Renderers\XmlErrorRenderer' => '/Error/Renderers/XmlErrorRenderer.php',
                'Slim\Exception\HttpBadRequestException' => '/Exception/HttpBadRequestException.php',
                'Slim\Exception\HttpException' => '/Exception/HttpException.php',
                'Slim\Exception\HttpForbiddenException' => '/Exception/HttpForbiddenException.php',
                'Slim\Exception\HttpGoneException' => '/Exception/HttpGoneException.php',
                'Slim\Exception\HttpInternalServerErrorException' => '/Exception/HttpInternalServerErrorException.php',
                'Slim\Exception\HttpMethodNotAllowedException' => '/Exception/HttpMethodNotAllowedException.php',
                'Slim\Exception\HttpNotFoundException' => '/Exception/HttpNotFoundException.php',
                'Slim\Exception\HttpNotImplementedException' => '/Exception/HttpNotImplementedException.php',
                'Slim\Exception\HttpSpecializedException' => '/Exception/HttpSpecializedException.php',
                'Slim\Exception\HttpTooManyRequestsException' => '/Exception/HttpTooManyRequestsException.php',
                'Slim\Exception\HttpUnauthorizedException' => '/Exception/HttpUnauthorizedException.php',
                'Slim\Factory\AppFactory' => '/Factory/AppFactory.php',
                'Slim\Factory\ServerRequestCreatorFactory' => '/Factory/ServerRequestCreatorFactory.php',
                'Slim\Factory\Psr17\GuzzlePsr17Factory' => '/Factory/Psr17/GuzzlePsr17Factory.php',
                'Slim\Factory\Psr17\HttpSoftPsr17Factory' => '/Factory/Psr17/HttpSoftPsr17Factory.php',
                'Slim\Factory\Psr17\LaminasDiactorosPsr17Factory' => '/Factory/Psr17/LaminasDiactorosPsr17Factory.php',
                'Slim\Factory\Psr17\NyholmPsr17Factory' => '/Factory/Psr17/NyholmPsr17Factory.php',
                'Slim\Factory\Psr17\Psr17Factory' => '/Factory/Psr17/Psr17Factory.php',
                'Slim\Factory\Psr17\Psr17FactoryProvider' => '/Factory/Psr17/Psr17FactoryProvider.php',
                'Slim\Factory\Psr17\ServerRequestCreator' => '/Factory/Psr17/ServerRequestCreator.php',
                'Slim\Factory\Psr17\SlimHttpPsr17Factory' => '/Factory/Psr17/SlimHttpPsr17Factory.php',
                'Slim\Factory\Psr17\SlimHttpServerRequestCreator' => '/Factory/Psr17/SlimHttpServerRequestCreator.php',
                'Slim\Factory\Psr17\SlimPsr17Factory' => '/Factory/Psr17/SlimPsr17Factory.php',
                'Slim\Handlers\ErrorHandler' => '/Handlers/ErrorHandler.php',
                'Slim\Handlers\Strategies\RequestHandler' => '/Handlers/Strategies/RequestHandler.php',
                'Slim\Handlers\Strategies\RequestResponse' => '/Handlers/Strategies/RequestResponse.php',
                'Slim\Handlers\Strategies\RequestResponseArgs' => '/Handlers/Strategies/RequestResponseArgs.php',
                'Slim\Handlers\Strategies\RequestResponseNamedArgs' => '/Handlers/Strategies/RequestResponseNamedArgs.php',
                'Slim\Interfaces\AdvancedCallableResolverInterface' => '/Interfaces/AdvancedCallableResolverInterface.php',
                'Slim\Interfaces\CallableResolverInterface' => '/Interfaces/CallableResolverInterface.php',
                'Slim\Interfaces\DispatcherInterface' => '/Interfaces/DispatcherInterface.php',
                'Slim\Interfaces\ErrorHandlerInterface' => '/Interfaces/ErrorHandlerInterface.php',
                'Slim\Interfaces\ErrorRendererInterface' => '/Interfaces/ErrorRendererInterface.php',
                'Slim\Interfaces\InvocationStrategyInterface' => '/Interfaces/InvocationStrategyInterface.php',
                'Slim\Interfaces\MiddlewareDispatcherInterface' => '/Interfaces/MiddlewareDispatcherInterface.php',
                'Slim\Interfaces\Psr17FactoryInterface' => '/Interfaces/Psr17FactoryInterface.php',
                'Slim\Interfaces\Psr17FactoryProviderInterface' => '/Interfaces/Psr17FactoryProviderInterface.php',
                'Slim\Interfaces\RequestHandlerInvocationStrategyInterface' => '/Interfaces/RequestHandlerInvocationStrategyInterface.php',
                'Slim\Interfaces\RouteCollectorInterface' => '/Interfaces/RouteCollectorInterface.php',
                'Slim\Interfaces\RouteCollectorProxyInterface' => '/Interfaces/RouteCollectorProxyInterface.php',
                'Slim\Interfaces\RouteGroupInterface' => '/Interfaces/RouteGroupInterface.php',
                'Slim\Interfaces\RouteInterface' => '/Interfaces/RouteInterface.php',
                'Slim\Interfaces\RouteParserInterface' => '/Interfaces/RouteParserInterface.php',
                'Slim\Interfaces\RouteResolverInterface' => '/Interfaces/RouteResolverInterface.php',
                'Slim\Interfaces\ServerRequestCreatorInterface' => '/Interfaces/ServerRequestCreatorInterface.php',
                'Slim\Middleware\BodyParsingMiddleware' => '/Middleware/BodyParsingMiddleware.php',
                'Slim\Middleware\ContentLengthMiddleware' => '/Middleware/ContentLengthMiddleware.php',
                'Slim\Middleware\ErrorMiddleware' => '/Middleware/ErrorMiddleware.php',
                'Slim\Middleware\MethodOverrideMiddleware' => '/Middleware/MethodOverrideMiddleware.php',
                'Slim\Middleware\OutputBufferingMiddleware' => '/Middleware/OutputBufferingMiddleware.php',
                'Slim\Middleware\RoutingMiddleware' => '/Middleware/RoutingMiddleware.php',
                'Slim\Routing\Dispatcher' => '/Routing/Dispatcher.php',
                'Slim\Routing\FastRouteDispatcher' => '/Routing/FastRouteDispatcher.php',
                'Slim\Routing\Route' => '/Routing/Route.php',
                'Slim\Routing\RouteCollector' => '/Routing/RouteCollector.php',
                'Slim\Routing\RouteCollectorProxy' => '/Routing/RouteCollectorProxy.php',
                'Slim\Routing\RouteContext' => '/Routing/RouteContext.php',
                'Slim\Routing\RouteGroup' => '/Routing/RouteGroup.php',
                'Slim\Routing\RouteParser' => '/Routing/RouteParser.php',
                'Slim\Routing\RouteResolver' => '/Routing/RouteResolver.php',
                'Slim\Routing\RouteRunner' => '/Routing/RouteRunner.php',
                'Slim\Routing\RoutingResults' => '/Routing/RoutingResults.php',
            ];
        }
        $cn = strtolower($class);
        $lc = array_change_key_case($classes, CASE_LOWER);
        if (isset($lc[$cn])) {
            require __DIR__ . $lc[$cn];
        }
    },
    true,
    false
);
