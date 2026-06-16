<?php
namespace Plinct\Cms\Http\Controllers\Modules\Thing\CreativeWork;

use GuzzleHttp\Exception\GuzzleException;
use Plinct\Cms\Application\Modules\ModuleUseCase;
use Plinct\Cms\Http\Controllers\Abstracts\ControllerAbstract;
use Plinct\Cms\Http\Controllers\SupportController;
use Plinct\Cms\Http\View\Modules\Thing\CreativeWork\MediaObject\MediaObjectView;
use Psr\Http\Message\ResponseInterface;
use Psr\Http\Message\ServerRequestInterface;

class MediaObjectController extends ControllerAbstract
{
	public function __construct(
		ModuleUseCase $moduleUseCase,
		MediaObjectView $view
	) {
		parent::__construct($moduleUseCase, $view);
	}

	/**
	 * @throws GuzzleException
	 */
	public function edit(ServerRequestInterface $request, ResponseInterface $response): ResponseInterface
	{
		$request = $request->withQueryParams($request->getQueryParams() + ['properties'=>'isPartOf']);
		return parent::edit($request, $response);
	}

	/**
	 * @throws GuzzleException
	 */
	public function show(ServerRequestInterface $request, ResponseInterface $response): ResponseInterface
	{
		$queryParams = $request->getQueryParams();
		$thing = $request->getAttributes()['thing'];
		$data = $this->moduleUseCase->find('mediaObject', ['thing'=>$thing]+$queryParams);
		SupportController::returnEditClause($this->view, $data);
		$response->getBody()->write($this->view->render());
		return $response;
	}
}
