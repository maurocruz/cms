<?php

use Plinct\Cms\Http\Controllers\Modules\ActionController;
use Plinct\Cms\Http\Controllers\Modules\CertificationController;
use Plinct\Cms\Http\Controllers\Modules\CollectionController;
use Plinct\Cms\Http\Controllers\Modules\CreativeWorkController;
use Plinct\Cms\Http\Controllers\Modules\MediaObjectController;
use Plinct\Cms\Http\Controllers\Modules\ModuleCreateController;
use Plinct\Cms\Http\Controllers\Modules\ModuleActionController;
use Plinct\Cms\Http\Controllers\Modules\ModuleUpdateController;
use Plinct\Cms\Http\Controllers\Modules\ProductController;
use Slim\Routing\RouteCollectorProxy;

return function (RouteCollectorProxy $route)
{
	// ACTION
	$route->get('/action', [ActionController::class,'index'])->setName('action.modules.index');
	$route->get('/action/edit/{id}', [ActionController::class,'edit'])->setName('action.modules.edit');
	$route->get('/action/new', [ActionController::class,'new'])->setName('action.modules.new');
	// CERTIFICATION
	$route->get('/certification', [CertificationController::class,'index'])->setName('certification.modules.index');
	$route->get('/certification/edit[/{id}]', [CertificationController::class,'edit'])->setName('certification.modules.edit');
	$route->get('/certification/new', [CertificationController::class,'new'])->setName('certification.modules.new');
	// COLLECTION
	$route->get('/collection', [CollectionController::class,'index'])->setName('collection.modules.index');
	$route->get('/collection/edit[/{id}]', [CollectionController::class,'edit'])->setName('collection.modules.edit');
	$route->get('/collection/new', [CollectionController::class,'new'])->setName('collection.modules.new');
	// CREATIVEWORK
	$route->get('/creativeWork', [CreativeWorkController::class,'index'])->setName('creativeWork.modules.index');
	$route->get('/creativeWork/edit[/{id}]', [CreativeWorkController::class,'edit'])->setName('creativeWork.modules.edit');
	$route->get('/creativeWork/new', [CreativeWorkController::class,'new'])->setName('creativeWork.modules.new');
	// MEDIA OBJECT
	$route->get('/mediaObject', [MediaObjectController::class,'index'])->setName('mediaObject.modules.index');
	$route->get('/mediaObject/edit[/{id}]', [MediaObjectController::class,'edit'])->setName('mediaObject.modules.edit');
	$route->get('/mediaObject/new', [MediaObjectController::class,'new'])->setName('mediaObject.modules.new');
	// PRODUCT
	$route->get('/product', [ProductController::class,'index'])->setName('product.modules.index');
	$route->get('/product/edit[/{id}]', [ProductController::class,'edit'])->setName('product.modules.edit');
	$route->get('/product/new', [ProductController::class,'new'])->setName('product.modules.new');
	// MODULES ACTIONS
	$route->post('/{type}/create', ModuleCreateController::class)->setName('module.create');
	$route->post('/{type}/update', ModuleUpdateController::class)->setName('module.update');
	$route->post('/{type}/delete', [ModuleActionController::class,'delete'])->setName('module.delete');
};
