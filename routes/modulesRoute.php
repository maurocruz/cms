<?php

use Plinct\Cms\Http\Controllers\Modules\Thing\Action\ActionController;
use Plinct\Cms\Http\Controllers\Modules\Thing\CreativeWork\ArticleController;
use Plinct\Cms\Http\Controllers\Modules\Thing\CreativeWork\BookController;
use Plinct\Cms\Http\Controllers\Modules\Thing\CreativeWork\CertificationController;
use Plinct\Cms\Http\Controllers\Modules\Thing\CreativeWork\CollectionController;
use Plinct\Cms\Http\Controllers\Modules\Thing\CreativeWork\CreativeWorkController;
use Plinct\Cms\Http\Controllers\Modules\Thing\CreativeWork\ImageObjectController;
use Plinct\Cms\Http\Controllers\Modules\Thing\CreativeWork\VideoObjectController;
use Plinct\Cms\Http\Controllers\Modules\Thing\CreativeWork\WebPageController;
use Plinct\Cms\Http\Controllers\Modules\Thing\CreativeWork\WebPageElementController;
use Plinct\Cms\Http\Controllers\Modules\Thing\CreativeWork\WebSiteController;
use Plinct\Cms\Http\Controllers\Modules\Thing\Event\EventController;
use Plinct\Cms\Http\Controllers\Modules\Thing\Intangible\InvoiceController;
use Plinct\Cms\Http\Controllers\Modules\Thing\Intangible\Order\OrderController;
use Plinct\Cms\Http\Controllers\Modules\Thing\Organization\LocalBusinessController;
use Plinct\Cms\Http\Controllers\Modules\Thing\Organization\OrganizationController;
use Plinct\Cms\Http\Controllers\Modules\Thing\CreativeWork\MediaObjectController;
use Plinct\Cms\Http\Controllers\Modules\ModuleCreateController;
use Plinct\Cms\Http\Controllers\Modules\ModuleActionController;
use Plinct\Cms\Http\Controllers\Modules\ModuleUpdateController;
use Plinct\Cms\Http\Controllers\Modules\ProductController;
use Plinct\Cms\Http\Controllers\Modules\Thing\Place\PlaceController;
use Slim\Routing\RouteCollectorProxy;

return function (RouteCollectorProxy $route)
{
	// ACTION
	$route->get('/action', [ActionController::class,'index'])->setName('action.modules.index');
	$route->get('/action/edit/{id}', [ActionController::class,'edit'])->setName('action.modules.edit');
	$route->get('/action/new', [ActionController::class,'new'])->setName('action.modules.new');
	$route->post('/action/delete', [ActionController::class,'delete'])->setName('action.modules.delete');

	// ARTICLE
	$route->get('/article', [ArticleController::class,'index'])->setName('article.modules.index');
	$route->get('/article/edit[/{id}]', [ArticleController::class, 'edit'])->setName('article.modules.edit');
	$route->get('/article/new', [ArticleController::class,'new'])->setName('article.modules.new');

	// BOOK
	$route->get('/book', [BookController::class,'index'])->setName('book.modules.index');
	$route->get('/book/edit[/{id}]', [BookController::class, 'edit'])->setName('book.modules.edit');
	$route->get('/book/new', [BookController::class,'new'])->setName('book.modules.new');

	// CERTIFICATION
	$route->get('/certification', [CertificationController::class,'index'])->setName('certification.modules.index');
	$route->get('/certification/edit[/{id}]', [CertificationController::class, 'edit'])->setName('certification.modules.edit');
	$route->get('/certification/new', [CertificationController::class,'new'])->setName('certification.modules.new');

	// COLLECTION
	$route->get('/collection', [CollectionController::class,'index'])->setName('collection.modules.index');
	$route->get('/collection/edit[/{id}]', [CollectionController::class, 'edit'])->setName('collection.modules.edit');
	$route->get('/collection/show[/{thing}]', [CollectionController::class, 'show'])->setName('collection.modules.edit');
	$route->get('/collection/new', [CollectionController::class,'new'])->setName('collection.modules.new');

	// CREATIVEWORK
	$route->get('/creativeWork', [CreativeWorkController::class,'index'])->setName('creativeWork.modules.index');
	$route->get('/creativeWork/edit[/{id}]', [CreativeWorkController::class, 'edit'])->setName('creativeWork.modules.edit');
	$route->get('/creativeWork/new', [CreativeWorkController::class,'new'])->setName('creativeWork.modules.new');

	// EVENT
	$route->get('/event', [EventController::class,'index'])->setName('event.modules.index');
	$route->get('/event/edit[/{idevent}]', [EventController::class, 'show'])->setName('event.modules.edit');
	$route->get('/event/new', [EventController::class,'new'])->setName('event.modules.new');
	$route->post('/event/update', [EventController::class, 'update'])->setName('event.modules.update');
	$route->post('/event/create', [EventController::class, 'create'])->setName('event.modules.create');

	// IMAGE OBJECT
	$route->get('/imageObject', [ImageObjectController::class,'index'])->setName('imageObject.modules.index');
	$route->get('/imageObject/edit[/{id}]', [ImageObjectController::class, 'edit'])->setName('imageObject.modules.edit');
	$route->get('/imageObject/new', [ImageObjectController::class,'new'])->setName('imageObject.modules.new');

	// INVOICE
	$route->get('/invoice',[InvoiceController::class,'index'])->setName('invoice.modules.index');

	// LOCAL BUSINESS
	$route->get('/localBusiness', [LocalBusinessController::class,'index'])->setName('localBusiness.modules.index');
	$route->get('/localBusiness/edit[/{id}]', [LocalBusinessController::class, 'edit'])->setName('localBusiness.modules.edit');
	$route->get('/localBusiness/new', [LocalBusinessController::class,'new'])->setName('localBusiness.modules.new');

	// MEDIA OBJECT
	$route->get('/mediaObject', [MediaObjectController::class,'index'])->setName('mediaObject.modules.index');
	$route->get('/mediaObject/edit[/{id}]', [MediaObjectController::class, 'edit'])->setName('mediaObject.modules.edit');
	$route->get('/mediaObject/show[/{thing}]', [MediaObjectController::class, 'show'])->setName('mediaObject.modules.edit');
	$route->get('/mediaObject/new', [MediaObjectController::class,'new'])->setName('mediaObject.modules.new');

	// ORDER
	$route->get('/order', [OrderController::class,'index'])->setName('order.modules.index');
	$route->get('/order/edit[/{id}]', [OrderController::class, 'edit'])->setName('order.modules.edit');
	$route->get('/order/new', [OrderController::class,'new'])->setName('order.modules.new');

	// ORGANIZATION
	$route->get('/organization', [OrganizationController::class,'index'])->setName('product.modules.index');
	$route->get('/organization/edit[/{id}]', [OrganizationController::class, 'edit'])->setName('product.modules.edit');
	$route->get('/organization/new', [OrganizationController::class,'new'])->setName('product.modules.new');

	// PLACE
	$route->get('/place', [PlaceController::class, 'index'])->setName('place.modules.index');
	$route->get('/place/edit[/{id}]', [PlaceController::class, 'edit'])->setName('place.modules.edit');
	$route->get('/place/new', [PlaceController::class,'new'])->setName('place.modules.new');

	// PRODUCT
	$route->get('/product', [ProductController::class,'index'])->setName('product.modules.index');
	$route->get('/product/edit[/{id}]', [ProductController::class, 'edit'])->setName('product.modules.edit');
	$route->get('/product/new', [ProductController::class,'new'])->setName('product.modules.new');

	// VIDEO OBJECT
	$route->get('/videoObject', [VideoObjectController::class, 'index'])->setName('videoObject.modules.index');
	$route->get('/videoObject/edit[/{id}]', [VideoObjectController::class, 'edit'])->setName('videoObject.modules.edit');
	$route->get('/videoObject/new', [VideoObjectController::class,'new'])->setName('videoObject.modules.new');

	// WEB PAGE
	$route->get('/webPage', [WebPageController::class,'index'])->setName('module.modules.index');
	$route->get('/webPage/edit[/{idwebpage}]', [WebPageController::class, 'edit'])->setName('webPage.modules.edit');
	$route->get('/webPage/new', [WebPageController::class,'create'])->setName('webPage.modules.new');

	// WEB PAGE ELEMENT
	$route->get('/webPageElement', [WebPageElementController::class,'index'])->setName('webPageElement.modules.index');
	$route->get('/webPageElement/edit[/{idwebPageElement}]', [WebPageElementController::class, 'edit'])->setName('webPageElement.modules.edit');
	$route->get('/webPageElement/new', [WebPageElementController::class,'new'])->setName('webPageElement.modules.new');

	// WEBSITE
	$route->get('/webSite', [WebSiteController::class,'index'])->setName('webSite.modules.index');
	$route->get('/webSite/edit[/{idwebSite}]', [WebSiteController::class, 'edit'])->setName('webSite.modules.edit');
	$route->get('/webSite/new', [WebSiteController::class,'new'])->setName('webSite.modules.new');

	// MODULES ACTIONS
	$route->post('/{type}/create', ModuleCreateController::class)->setName('module.create');
	$route->post('/{type}/update', ModuleUpdateController::class)->setName('module.update');
	$route->post('/{type}/delete', [ModuleActionController::class,'delete'])->setName('module.delete');
};
