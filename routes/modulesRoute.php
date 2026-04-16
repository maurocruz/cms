<?php

use Plinct\Cms\Http\Controllers\Modules\Thing\Action\ActionController;
use Plinct\Cms\Http\Controllers\Modules\CertificationController;
use Plinct\Cms\Http\Controllers\Modules\CollectionController;
use Plinct\Cms\Http\Controllers\Modules\CreativeWork\WebPageElementController;
use Plinct\Cms\Http\Controllers\Modules\CreativeWorkController;
use Plinct\Cms\Http\Controllers\Modules\MediaObjectController;
use Plinct\Cms\Http\Controllers\Modules\ModuleCreateController;
use Plinct\Cms\Http\Controllers\Modules\ModuleActionController;
use Plinct\Cms\Http\Controllers\Modules\ModuleUpdateController;
use Plinct\Cms\Http\Controllers\Modules\ProductController;
use Plinct\Cms\Http\Controllers\Modules\CreativeWork\WebPageController;
use Plinct\Cms\Http\Controllers\Modules\CreativeWork\WebSiteController;
use Slim\Routing\RouteCollectorProxy;

return function (RouteCollectorProxy $route)
{
	// ACTION
	$route->get('/action', [ActionController::class,'index'])->setName('action.modules.index');
	$route->get('/action/edit/{id}', [ActionController::class,'edit'])->setName('action.modules.edit');
	$route->get('/action/new', [ActionController::class,'new'])->setName('action.modules.new');
	$route->post('/action/delete', [ActionController::class,'delete'])->setName('action.modules.delete');

	// CERTIFICATION
	$route->get('/certification', [CertificationController::class,'index'])->setName('certification.modules.index');
	$route->get('/certification/edit[/{id}]', [CertificationController::class, 'show'])->setName('certification.modules.edit');
	$route->get('/certification/new', [CertificationController::class,'new'])->setName('certification.modules.new');

	// COLLECTION
	$route->get('/collection', [CollectionController::class,'index'])->setName('collection.modules.index');
	$route->get('/collection/edit[/{id}]', [CollectionController::class, 'show'])->setName('collection.modules.edit');
	$route->get('/collection/new', [CollectionController::class,'new'])->setName('collection.modules.new');

	// CREATIVEWORK
	$route->get('/creativeWork', [CreativeWorkController::class,'index'])->setName('creativeWork.modules.index');
	$route->get('/creativeWork/edit[/{id}]', [CreativeWorkController::class, 'show'])->setName('creativeWork.modules.edit');
	$route->get('/creativeWork/new', [CreativeWorkController::class,'new'])->setName('creativeWork.modules.new');

	// MEDIA OBJECT
	$route->get('/mediaObject', [MediaObjectController::class,'index'])->setName('mediaObject.modules.index');
	$route->get('/mediaObject/edit[/{id}]', [MediaObjectController::class, 'show'])->setName('mediaObject.modules.edit');
	$route->get('/mediaObject/new', [MediaObjectController::class,'new'])->setName('mediaObject.modules.new');

	// PRODUCT
	$route->get('/product', [ProductController::class,'index'])->setName('product.modules.index');
	$route->get('/product/edit[/{id}]', [ProductController::class, 'show'])->setName('product.modules.edit');
	$route->get('/product/new', [ProductController::class,'new'])->setName('product.modules.new');

	// WEB PAGE
	$route->get('/webPage', [WebPageController::class,'index'])->setName('module.modules.index');
	$route->get('/webPage/edit[/{idwebpage}]', [WebPageController::class, 'show'])->setName('webPage.modules.edit');
	$route->get('/webPage/new', [WebPageController::class,'create'])->setName('webPage.modules.new');

	// WEB PAGE ELEMENT
	$route->get('/webPageElement', [WebPageElementController::class,'index'])->setName('webPageElement.modules.index');
	$route->get('/webPageElement/edit[/{idwebPageElement}]', [WebPageElementController::class, 'show'])->setName('webPageElement.modules.edit');
	$route->get('/webPageElement/new', [WebPageElementController::class,'new'])->setName('webPageElement.modules.new');

	// WEBSITE
	$route->get('/webSite', [WebSiteController::class,'index'])->setName('webSite.modules.index');
	$route->get('/webSite/edit[/{idwebSite}]', [WebSiteController::class, 'show'])->setName('webSite.modules.edit');
	$route->get('/webSite/new', [WebSiteController::class,'new'])->setName('webSite.modules.new');


	// MODULES ACTIONS
	$route->post('/{type}/create', ModuleCreateController::class)->setName('module.create');
	$route->post('/{type}/update', ModuleUpdateController::class)->setName('module.update');
	$route->post('/{type}/delete', [ModuleActionController::class,'delete'])->setName('module.delete');
};
