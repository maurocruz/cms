<?php

use Plinct\Cms\Http\Controllers\Auth\RegisterFormController;
use Plinct\Cms\Http\Controllers\User\PrivilegesController;
use Plinct\Cms\Http\Controllers\User\UserController;
use Slim\Routing\RouteCollectorProxy;

return function (RouteCollectorProxy $route)
{
	$route->group('/user', function (RouteCollectorProxy $route) {
		$route->get('',[UserController::class, 'list'])->setName('user.list.read');
		$route->get('/edit/{id}',[UserController::class, 'show'])->setName('user.show.read');
		$route->get('/new', RegisterFormController::class)->setName('user.new.read');
		$route->post('/delete', [UserController::class, 'delete'])->setName('user.delete.send');

		// PRIVILEGES
		$route->group('/privileges', function (RouteCollectorProxy $route) {
			$route->post('/create', [PrivilegesController::class,'create'])->setName('user.privileges.create');
			$route->post('/update', [PrivilegesController::class, 'update'])->setName('user.privileges.update');
			$route->post('/delete', [PrivilegesController::class, 'delete'])->setName('user.privileges.delete');
		});
	});
};