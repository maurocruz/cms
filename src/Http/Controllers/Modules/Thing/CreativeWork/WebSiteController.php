<?php
namespace Plinct\Cms\Http\Controllers\Modules\Thing\CreativeWork;

use Plinct\Cms\Application\Context\RequestContext;
use Plinct\Cms\Application\Modules\ModuleUseCase;
use Plinct\Cms\Application\Modules\Thing\CreativeWork\WebSiteUseCase;
use Plinct\Cms\Http\Controllers\Abstracts\ControllerAbstract;
use Plinct\Cms\Http\View\Modules\Thing\CreativeWork\WebSite\WebSiteView;
use Psr\Http\Message\ResponseInterface;
use Psr\Http\Message\ServerRequestInterface;

class WebSiteController extends ControllerAbstract
{
	public function __construct(
		ModuleUseCase $moduleUseCase,
		readonly private WebSiteUseCase $webSiteUseCase,
		WebSiteView $view
	) {
		parent::__construct($moduleUseCase, $view);
	}

	public function edit(ServerRequestInterface $request, ResponseInterface $response): ResponseInterface
	{
		$context = $request->getAttribute(RequestContext::class);
		$this->view->setContext($context);
		$idwebSite = $request->getAttributes()['idwebSite'];
		$queryParams = $request->getQueryParams();
		$useCaseData = $this->webSiteUseCase->show($idwebSite, $queryParams);
		$this->view->edit($useCaseData, $queryParams);
		$response->getBody()->write($this->view->render());
		return $response;
	}
}
