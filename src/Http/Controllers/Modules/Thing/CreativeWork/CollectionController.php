<?php
namespace Plinct\Cms\Http\Controllers\Modules\Thing\CreativeWork;

use GuzzleHttp\Exception\GuzzleException;
use Plinct\Cms\Application\Context\RequestContext;
use Plinct\Cms\Application\Modules\ModuleUseCase;
use Plinct\Cms\Http\Controllers\Abstracts\ControllerAbstract;
use Plinct\Cms\Http\Controllers\SupportController;
use Plinct\Cms\Http\View\Modules\Thing\CreativeWork\Collection\CollectionView;
use Psr\Http\Message\ResponseInterface;
use Psr\Http\Message\ServerRequestInterface;

class CollectionController extends ControllerAbstract
{
	public function __construct(
		ModuleUseCase $moduleUseCase,
		CollectionView $view
	) {
		parent::__construct($moduleUseCase, $view);
	}


	/**
	 * @throws GuzzleException
	 */
	public function edit(ServerRequestInterface $request, ResponseInterface $response): ResponseInterface
	{
		return parent::edit($request, $response);
	}

	/**
	 * @throws GuzzleException
	 */
	public function show(ServerRequestInterface $request, ResponseInterface $response): ResponseInterface
	{
		$context = $request->getAttribute(RequestContext::class);
		$this->view->setContext($context);
		$thing = $request->getAttribute('thing');
		$queryParams = $request->getQueryParams();
		$data = $this->moduleUseCase->find('collection',['thing' => $thing] + $queryParams);
		SupportController::returnEditClause($this->view, $data);
		$response->getBody()->write($this->view->render());
		return $response;
	}
}
