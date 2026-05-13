<?php
namespace Plinct\Cms\Http\View\Modules\Thing\CreativeWork\WebPage;

use Plinct\Cms\Http\Support\SupportHttp;
use Plinct\Cms\Http\View\Component\ComponentFactory;
use Plinct\Cms\Http\View\Modules\Thing\CreativeWork\WebSite\WebSiteComponent;

class WebPageView extends WebPageEditView
{

	public function index(array $data = null, array $queryParams = []): void
	{
		$idIsPartOf = null;
		if ($data['status'] === true && !empty($data['data'])) {
			$items = $data['data'];
			$item = $items[0];
			$typeBuilder = SupportHttp::typeBuilder($item);
			$idIsPartOf = $typeBuilder->getIdthing();
			$this->addHeader(
				WebSiteComponent::navbarItem($typeBuilder),
			);
		}

		$this->addHeader(
			WebPageComponentView::navbarMasterWebPage($queryParams)
		);

		$this->addMain(
			ComponentFactory::reactShell('webPage')->setIdHasPart($idIsPartOf)->setDataset('opensection',true)->ready()
		);
	}

	public function new(array $data = null, array $queryParams = []): void
	{
		if ($data['status'] === false) {
			$this->warning($data['message']);
		}
		$webSiteValue = $data['data'][0];
		$typeBuilder = SupportHttp::typeBuilder($webSiteValue);

		// NAVBAR PARENT
		$this->addHeader(
			WebSiteComponent::navbarItem($typeBuilder)
		);

		// NAVBAR MASTER
		$this->addHeader(
			WebPageComponentView::navbar($queryParams)
		);

		// FORM
		$this->addMain(
			ComponentFactory::box()->simpleBox(
				WebPageComponentView::formWebPage('create', $webSiteValue),
				_('New webPage')
			)
		);
	}
}
