<?php
namespace Plinct\Cms\Http\Controllers\Modules\Thing\Event;

use GuzzleHttp\Exception\GuzzleException;
use Plinct\Cms\Application\Context\RequestContext;
use Plinct\Cms\Application\Modules\Thing\Event\EventReadUseCase;
use Plinct\Cms\Application\Modules\Thing\Event\EventUseCase;
use Plinct\Cms\Http\Support\SupportHttp;
use Plinct\Cms\Http\View\Modules\Thing\Event\EventView;
use Psr\Http\Message\ResponseInterface;
use Psr\Http\Message\ServerRequestInterface;

readonly class EventController
{
	public function __construct(
		private EventReadUseCase $eventReadUseCase,
		private EventUseCase     $eventUseCase,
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

	/**
	 * @throws GuzzleException
	 */
	public function create(ServerRequestInterface $request, ResponseInterface $response): ResponseInterface
	{
		$type = $request->getAttributes()['type'];
		$params = $request->getParsedBody();
		$filesUpload = $request->getUploadedFiles();
		$dataUseCase = $this->eventUseCase->create($params, $filesUpload);
		$location = "/admin/".$type."/edit/".$dataUseCase['data']['id'.$type];
		return $response->withHeader('Location', $location)->withStatus(302);
	}

	/**
	 * @throws GuzzleException
	 */
	public function update(ServerRequestInterface $request, ResponseInterface $response): ResponseInterface
	{
		$params = $request->getParsedBody();
		$dataUseCase = $this->eventUseCase->update($params);
		$httpReferer = strtok($_SERVER['HTTP_REFERER'],'?');
		if ($dataUseCase['status'] === true) {
			$location = $httpReferer . "?ntcc=". SupportHttp::encodeCript($dataUseCase['message']);
		} else {
			$location = $httpReferer . "?wrnc=". SupportHttp::encodeCript($dataUseCase['message'] . " " . ($dataUseCase['data']['message'] ?? ""));
		}
		return $response->withHeader('Location', $location)->withStatus(302);
	}
}
