<?php
namespace Plinct\Cms\Http\Controllers\Modules\Thing\CreativeWork;

use GuzzleHttp\Exception\GuzzleException;
use Plinct\Cms\Application\Context\RequestContext;
use Plinct\Cms\Application\Modules\ModuleUseCase;
use Plinct\Cms\Application\Modules\Thing\CreativeWork\WebPageElementUseCase;
use Plinct\Cms\Http\Controllers\Abstracts\ControllerAbstract;
use Plinct\Cms\Http\View\Modules\Thing\CreativeWork\WebPageElement\WebPageElementView;
use Psr\Http\Message\ResponseInterface;
use Psr\Http\Message\ServerRequestInterface;

class WebPageElementController extends ControllerAbstract
{
	public function __construct(
		private readonly WebPageElementUseCase $webPageElementUseCase,
		ModuleUseCase $moduleUseCase,
		WebPageElementView $view
	)	{
		parent::__construct($moduleUseCase, $view);
	}

	/**
	 * @throws GuzzleException
	 */
	public function index(ServerRequestInterface $request, ResponseInterface $response): ResponseInterface
	{
		$context = $request->getAttribute(RequestContext::class);
		$this->view->setContext($context);
		$queryParams = $request->getQueryParams();
		$useCaseData = $this->webPageElementUseCase->index($queryParams);
		$this->view->index($useCaseData, $queryParams);
		$response->getBody()->write($this->view->render());
		return $response;
	}

	public function edit(ServerRequestInterface $request, ResponseInterface $response): ResponseInterface
	{
		$context = $request->getAttribute(RequestContext::class);
		$this->view->setContext($context);
		$idwebPageElement = $request->getAttributes()['idwebPageElement'];
		$queryParams = $request->getQueryParams();
		$useCaseData = $this->webPageElementUseCase->show($idwebPageElement, $queryParams);
		if ($useCaseData['status'] !== true) {
			$response = $response->withHeader('Content-Type', 'application/json')->withStatus(500);
			$response->getBody()->write(json_encode($useCaseData));
		} elseif (empty($useCaseData['data'])) {
			$response = $response->withStatus(404);
			$this->view->warning('WebPageElement not found');
		} else {
			$this->view->edit($useCaseData['data'][0], $queryParams);
			$response->getBody()->write($this->view->render());
		}
		return $response;
	}
}
