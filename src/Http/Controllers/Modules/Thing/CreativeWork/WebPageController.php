<?php
namespace Plinct\Cms\Http\Controllers\Modules\Thing\CreativeWork;

use GuzzleHttp\Exception\GuzzleException;
use Plinct\Cms\Application\Context\RequestContext;
use Plinct\Cms\Application\Modules\ModuleUseCase;
use Plinct\Cms\Application\Modules\Thing\CreativeWork\WebPageUseCase;
use Plinct\Cms\Http\Controllers\Abstracts\ControllerAbstract;
use Plinct\Cms\Http\View\Modules\Thing\CreativeWork\WebPage\WebPageView;
use Psr\Http\Message\ResponseInterface;
use Psr\Http\Message\ServerRequestInterface;

class WebPageController extends ControllerAbstract
{
	public function __construct(
		private readonly WebPageUseCase $webPageUseCase,
		ModuleUseCase                   $moduleUseCase,
		WebPageView                     $view
	) {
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
		$useCaseData = $this->webPageUseCase->index($queryParams);
		$this->view->index($useCaseData, $queryParams);
		$response->getBody()->write($this->view->render());
		return $response;
	}

	public function edit(ServerRequestInterface $request, ResponseInterface $response): ResponseInterface
	{
		$context = $request->getAttribute(RequestContext::class);
		$this->view->setContext($context);
		$idwebpage = $request->getAttributes()['idwebpage'];
		$queryParams = $request->getQueryParams();
		// USE CASE
		$useCaseData = $this->webPageUseCase->show($idwebpage, $queryParams);
		// VIEW
		$this->view->edit($useCaseData, $queryParams);
		$response->getBody()->write($this->view->render());
		return $response;
	}

	/**
	 * @throws GuzzleException
	 */
	public function create(ServerRequestInterface $request, ResponseInterface $response): ResponseInterface
	{
		$context = $request->getAttribute(RequestContext::class);
		$this->view->setContext($context);
		$queryParams = $request->getQueryParams();
		$useCaseData = $this->webPageUseCase->create($queryParams);
		$this->view->new($useCaseData, $queryParams);
		$response->getBody()->write($this->view->render());
		return $response;
	}
}
