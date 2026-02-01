<?php

/** @var \Laravel\Lumen\Routing\Router $router */

/*
|--------------------------------------------------------------------------
| Application Routes
|--------------------------------------------------------------------------
|
| Here is where you can register all of the routes for an application.
| It is a breeze. Simply tell Lumen the URIs it should respond to
| and give it the Closure to call when that URI is requested.
|
*/

$router->get('/', function () use ($router) {
    return $router->app->version();
});

$router->get('/', 'EmployeeController@index');

$router->get('/create', 'EmployeeController@create');
$router->post('/store', 'EmployeeController@store');

$router->get('/show/{id}', 'EmployeeController@show');

$router->get('/edit/{id}', 'EmployeeController@edit');
$router->post('/update/{id}', 'EmployeeController@update');

$router->get('/delete/{id}', 'EmployeeController@destroy');
