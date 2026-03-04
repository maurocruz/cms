<?php
namespace Plinct\Cms\Http\Controllers\Modules;

use Plinct\Cms\Application\Modules\ModuleUseCase;
use Plinct\Cms\Http\Controllers\Abstracts\ControllerAbstract;
use Plinct\Cms\Http\View\Modules\CreativeWork\MediaObject\MediaObjectView;
use Psr\Http\Message\ResponseInterface;
use Psr\Http\Message\ServerRequestInterface;

class MediaObjectController extends ControllerAbstract
{
	public function __construct(ModuleUseCase $moduleUseCase, MediaObjectView $view)
	{
		parent::__construct($moduleUseCase, $view);
	}

	public function edit(ServerRequestInterface $request, ResponseInterface $response): ResponseInterface
	{
		$request = $request->withQueryParams($request->getQueryParams() + ['properties'=>'isPartOf']);
		return parent::edit($request, $response);
	}
}
