<?php
namespace Plinct\Cms\Http\Controllers\Modules\Thing\Intangible\Order;

use GuzzleHttp\Exception\GuzzleException;
use Plinct\Cms\Application\Context\RequestContext;
use Plinct\Cms\Application\Modules\Thing\Intangible\OrderUseCase;
use Plinct\Cms\Http\View\Modules\Thing\Intangible\Order\OrderView;
use Psr\Http\Message\ResponseInterface;
use Psr\Http\Message\ServerRequestInterface;

readonly class OrderController
{
	public function __construct(
		private OrderView $orderView,
		private OrderUseCase $orderUseCase
	) { }

	/**
	 * @throws GuzzleException
	 */
	public function index(ServerRequestInterface $request, ResponseInterface $response): ResponseInterface
	{
		$context = $request->getAttribute(RequestContext::class);
		$this->orderView->setContext($context);
		$dataUsecase = $this->orderUseCase->index($request->getQueryParams());
		$this->orderView->index($dataUsecase, $request->getQueryParams());
		$response->getBody()->write($this->orderView->render());
		return $response;
	}

	/**
	 * @throws GuzzleException
	 */
	public function edit(ServerRequestInterface $request, ResponseInterface $response): ResponseInterface
	{
		$context = $request->getAttribute(RequestContext::class);
		$this->orderView->setContext($context);
		$dataUseCase = $this->orderUseCase->show($request->getAttribute('id'));
		$this->orderView->edit($dataUseCase);
		$response->getBody()->write($this->orderView->render());
		return $response;
	}

	/**
	 * @throws GuzzleException
	 */
	public function new(ServerRequestInterface $request, ResponseInterface $response): ResponseInterface
	{
		$context = $request->getAttribute(RequestContext::class);
		$this->orderView->setContext($context);
		$dataUseCase = $this->orderUseCase->new($request->getQueryParams());
		$this->orderView->new($dataUseCase);
		$response->getBody()->write($this->orderView->render());
		return $response;
	}
}
