<?php
namespace Plinct\Cms\Http\Controllers\Modules\Thing\Organization;

use GuzzleHttp\Exception\GuzzleException;
use Plinct\Cms\Application\Context\RequestContext;
use Plinct\Cms\Application\Modules\Thing\Organization\OrganizationReadUseCase;
use Plinct\Cms\Http\View\Modules\Thing\Organization\OrganizationView;
use Psr\Http\Message\ResponseInterface;
use Psr\Http\Message\ServerRequestInterface;
use ReflectionException;

readonly class OrganizationController
{
	public function __construct(
		private OrganizationReadUseCase $organizationReadUseCase,
		private OrganizationView        $organizationView,
	) { }

	public function index(ServerRequestInterface $request, ResponseInterface $response): ResponseInterface
	{
		$context = $request->getAttribute(RequestContext::class);
		$this->organizationView->setContext($context);
		$this->organizationView->index();
		$response->getBody()->write($this->organizationView->render());
		return $response;
	}

	/**
	 * @throws ReflectionException|GuzzleException
	 */
	public function edit(ServerRequestInterface $request, ResponseInterface $response): ResponseInterface
	{
		$context = $request->getAttribute(RequestContext::class);
		$this->organizationView->setContext($context);
		$id = $request->getAttributes()['id'] ?? null;
		$queryParams = $request->getQueryParams();
		$dataUseCase = $this->organizationReadUseCase->show($id, $queryParams);
		if ($dataUseCase['status'] === true) {
			$this->organizationView->edit($dataUseCase['data']);
		} else {
			$this->organizationView->warning($dataUseCase['message']);
		}
		$response->getBody()->write($this->organizationView->render());
		return $response;
	}

	public function new(ServerRequestInterface $request, ResponseInterface $response): ResponseInterface
	{
		$context = $request->getAttribute(RequestContext::class);
		$this->organizationView->setContext($context);
		$this->organizationView->new();
		$response->getBody()->write($this->organizationView->render());
		return $response;
	}
}
