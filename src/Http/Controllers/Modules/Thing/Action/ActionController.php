<?php
namespace Plinct\Cms\Http\Controllers\Modules\Thing\Action;

use GuzzleHttp\Exception\GuzzleException;
use Plinct\Cms\Application\Context\RequestContext;
use Plinct\Cms\Application\Modules\ActionUseCase;
use Plinct\Cms\Application\Modules\Thing\Action\ActionDeleteUseCase;
use Plinct\Cms\Http\Controllers\SupportController;
use Plinct\Cms\Http\Support\SupportHttp;
use Plinct\Cms\Http\View\Modules\Thing\Action\ActionView;
use Psr\Http\Message\ResponseInterface;
use Psr\Http\Message\ServerRequestInterface;

readonly class ActionController
{
	public function __construct(
		private ActionView $view,
		private ActionUseCase $actionUseCase,
		private ActionDeleteUseCase $actionDeleteUseCase
	)	{	}

	/**
	 * @throws GuzzleException
	 */
	public function index(ServerRequestInterface $request, ResponseInterface $response): ResponseInterface
	{
		$context = $request->getAttribute(RequestContext::class);
		$this->view->setContext($context);
		$dataUseCase = $this->actionUseCase->withObject($request->getQueryParams());
		$this->view->index($dataUseCase);
		$response->getBody()->write($this->view->render());
		return $response;
	}

	/**
	 * @throws GuzzleException
	 */
	public function edit(ServerRequestInterface $request, ResponseInterface $response): ResponseInterface
	{
		$context = $request->getAttribute(RequestContext::class);
		$id = $request->getAttributes()['id'];
		$queryParams = $request->getQueryParams();
		$this->view->setContext($context);
		// USE CASE
		$dataUseCase = $this->actionUseCase->show($id, $queryParams);
		// VIEW
		SupportController::returnEditClause($this->view, $dataUseCase);
		$response->getBody()->write($this->view->render());
		return $response;
	}

	/**
	 * @throws GuzzleException
	 */
	public function new(ServerRequestInterface $request, ResponseInterface $response): ResponseInterface
	{
		$context = $request->getAttribute(RequestContext::class);
		$queryParams = $request->getQueryParams();
		$this->view->setContext($context);
		$dataUseCase = $this->actionUseCase->withObject($queryParams);
		$this->view->new($dataUseCase);
		$response->getBody()->write($this->view->render());
		return $response;
	}

	/**
	 * @throws GuzzleException
	 */
	public function delete(ServerRequestInterface $request, ResponseInterface $response): ResponseInterface
	{
		$parseBody = $request->getParsedBody();
		$dataUseCase = $this->actionDeleteUseCase->delete($parseBody);
		$data = $dataUseCase['data'];
		if ($dataUseCase['status'] === true) {
			$typeObject = lcfirst($data['typeObject']);
			$idobject = $data['idobject'];
			return $response->withStatus(302)->withHeader('Location', "/admin/$typeObject/edit/$idobject?ntcc=" . SupportHttp::encodeCript($dataUseCase['message']));
		} else {
			$idaction = $data['idaction'];
			return $response->withStatus(302)->withHeader('Location', "/admin/action/edit/$idaction?wrnc=" . SupportHttp::encodeCript($dataUseCase['message']));
		}
	}
}
