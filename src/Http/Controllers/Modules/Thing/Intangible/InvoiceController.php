<?php
namespace Plinct\Cms\Http\Controllers\Modules\Thing\Intangible;

use Exception;
use GuzzleHttp\Exception\GuzzleException;
use Plinct\Cms\Application\Context\RequestContext;
use Plinct\Cms\Application\Modules\Thing\Intangible\InvoiceUseCase;
use Plinct\Cms\Http\Controllers\SupportController;
use Plinct\Cms\Http\View\Modules\Thing\Intangible\Invoice\InvoiceView;
use Psr\Http\Message\ResponseInterface;
use Psr\Http\Message\ServerRequestInterface;

readonly class InvoiceController
{
	public function __construct(
		private InvoiceView $view,
		private InvoiceUseCase $invoiceUseCase
	) { }

	/**
	 * @throws GuzzleException
	 * @throws Exception
	 */
	public function index(ServerRequestInterface $request, ResponseInterface $response): ResponseInterface
	{
		$context = $request->getAttribute(RequestContext::class);
		$this->view->setContext($context);
		$queryParams = $request->getQueryParams();
		$sanitizedParams = SupportController::sanitizeParams($queryParams);
		$dataUsecase = $this->invoiceUseCase->index($sanitizedParams);
		if ($dataUsecase['status'] === false) {
			throw new Exception($dataUsecase['message']);
		} else {
			$data = $dataUsecase['data'];
		}
		$this->view->indexInvoice($data, $sanitizedParams);
		$response->getBody()->write($this->view->render());
		return $response;
	}
}
