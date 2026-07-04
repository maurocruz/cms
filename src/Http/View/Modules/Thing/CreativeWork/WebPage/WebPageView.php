<?php
namespace Plinct\Cms\Http\View\Modules\Thing\CreativeWork\WebPage;

use Plinct\Cms\Domain\Entities\CreativeWork\WebPage;
use Plinct\Cms\Domain\Entities\CreativeWork\WebSite;
use Plinct\Cms\Http\Support\SupportHttp;
use Plinct\Cms\Http\View\Component\ComponentFactory;
use Plinct\Cms\Http\View\Modules\Thing\CreativeWork\CreativeWorkView;
use Plinct\Cms\Http\View\Modules\Thing\CreativeWork\WebSite\WebSiteComponentView;

class WebPageView extends CreativeWorkView
{

	public function index(array $data = null, array $queryParams = null): void
	{
		$idIsPartOf = null;
		if ($data['status'] === true && !empty($data['data'])) {
			$items = $data['data'];
			$item = $items[0];
			$typeBuilder = SupportHttp::typeBuilder($item);
			$idIsPartOf = $typeBuilder->getIdthing();
			$this->addHeader(
				WebSiteComponentView::navbarItem($typeBuilder),
			);
		}

		$this->addHeader(
			WebPageComponentView::navbarMasterWebPage($queryParams)
		);

		$this->addMain(
			ComponentFactory::reactShell('webPage')->setIdHasPart($idIsPartOf)->setDataset('opensection',true)->ready()
		);
	}

	public function edit(array $data = null, array $queryParams = null): void
	{
		if ($data['status'] === false) {
			$this->warning($data['message']);
		} else {
			$value = $data['data'][0];
			$webPage = new WebPage($value);
			$isPartOf = $value['isPartOf'] ?? null;
			$querystrings = [];

			// NAVBAR PARENT
			if ($isPartOf) {
				$parentItem = $isPartOf[0];
				$webSite = new WebSite($parentItem);
				$querystrings = ['isPartOf'=> $webSite->idthing];
				$this->addHeader(
					WebSiteComponentView::navbarThing($webSite, 3)
				);
			}
			// NAVBAR MASTER
			$this->addHeader(
				WebPageComponentView::navbarMasterWebPage($querystrings)
			);
			// NAVBAR ITEM
			$this->addHeader(
				WebPageComponentView::navbarThing($webPage,5)
			);

			// FORM
			$this->addMain([
				ComponentFactory::box()->simpleBox(
					WebPageComponentView::formWebPage('update', $webPage),
					_('Edit webPage')
				),
				ComponentFactory::reactShell('imageObject')->setIdHasPart($webPage->idthing)->ready(),
				ComponentFactory::reactShell('propertyValue')->setIdHasPart($webPage->idthing)->ready(),
				ComponentFactory::reactShell('webPageElement')->setIdHasPart($webPage->idthing)->ready()
			]);
		}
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
			WebSiteComponentView::navbarItem($typeBuilder)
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
