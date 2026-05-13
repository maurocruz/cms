<?php
namespace Plinct\Cms\Http\Controllers\Modules\Thing\Event;

use GuzzleHttp\Exception\GuzzleException;
use Plinct\Cms\Application\Context\RequestContext;
use Plinct\Cms\Application\Modules\Thing\Event\EventReadUseCase;
use Plinct\Cms\Http\View\Modules\Thing\Event\EventView;
use Psr\Http\Message\ResponseInterface;
use Psr\Http\Message\ServerRequestInterface;

readonly class EventController
{
	public function __construct(
		private EventReadUseCase $eventReadUseCase,
		private EventView        $view
	) { }

	public function index(ServerRequestInterface $request, ResponseInterface $response): ResponseInterface
	{
		$context = $request->getAttribute(RequestContext::class);
		$this->view->setContext($context);
		$this->view->index();
		$response->getBody()->write($this->view->render());
		return $response;
	}

	/**
	 * @throws GuzzleException
	 */
	public function show(ServerRequestInterface $request, ResponseInterface $response): ResponseInterface
	{
		$context = $request->getAttribute(RequestContext::class);
		$this->view->setContext($context);
		$idevent = $request->getAttributes()['idevent'];
		$queryParams = $request->getQueryParams();
		$dataUseCase = $this->eventReadUseCase->show($idevent, $queryParams);
		if ($dataUseCase['status'] === true) {
			$this->view->edit($dataUseCase['data']);
		} else {
			$this->view->warning($dataUseCase['message']);
		}
		$response->getBody()->write($this->view->render());
		return $response;
	}

	public function new(ServerRequestInterface $request, ResponseInterface $response): ResponseInterface
	{
		$context = $request->getAttribute(RequestContext::class);
		$this->view->setContext($context);
		$this->view->new();
		$response->getBody()->write($this->view->render());
		return $response;
	}
}
