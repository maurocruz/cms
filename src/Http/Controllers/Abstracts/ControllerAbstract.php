<?php
namespace Plinct\Cms\Http\Controllers\Abstracts;

use GuzzleHttp\Exception\GuzzleException;
use Plinct\Cms\Application\Context\RequestContext;
use Plinct\Cms\Application\Modules\ModuleUseCase;
use Plinct\Cms\Http\Controllers\Contracts\ModuleControllerInterface;
use Plinct\Cms\Http\Controllers\SupportController;
use Plinct\Cms\Http\View\Contracts\ModulesViewInterface;
use Plinct\Cms\Http\View\Contracts\TemplateInterface;
use Psr\Http\Message\ResponseInterface;
use Psr\Http\Message\ServerRequestInterface;
use Slim\Routing\RouteContext;

abstract class ControllerAbstract implements ModuleControllerInterface
{
	public function __construct(
		protected readonly ModuleUseCase $moduleUseCase,
		protected readonly TemplateInterface|ModulesViewInterface $view
	) { }

	/**
	 * @param ServerRequestInterface $request
	 * @param ResponseInterface $response
	 * @return ResponseInterface
	 */
	public function index(ServerRequestInterface $request, ResponseInterface $response): ResponseInterface
	{
		$context = $request->getAttribute(RequestContext::class);
		$this->view->setContext($context);
		$this->view->index();
		$response->getBody()->write($this->view->render());
		return $response;
	}

	/**
	 * @param ServerRequestInterface $request
	 * @param ResponseInterface $response
	 * @return ResponseInterface
	 */
	public function new(ServerRequestInterface $request, ResponseInterface $response): ResponseInterface
	{
		$context = $request->getAttribute(RequestContext::class);
		$this->view->setContext($context);
		$this->view->new();
		$response->getBody()->write($this->view->render());
		return $response;
	}

	/**
	 * @throws GuzzleException
	 */
	public function edit(ServerRequestInterface $request, ResponseInterface $response): ResponseInterface
	{
		$route = RouteContext::fromRequest($request)->getRoute();
		$context = $request->getAttribute(RequestContext::class);
		$type = strtok($route->getName(),'.');
		$id = $request->getAttribute('id');
		$queryParams = $request->getQueryParams();
		$this->view->setContext($context);
		$data = $this->moduleUseCase->find($type,SupportController::parseParams($type, $id, $queryParams));
		SupportController::returnEditClause($this->view, $data);
		$response->getBody()->write($this->view->render());
		return $response;
	}
}
