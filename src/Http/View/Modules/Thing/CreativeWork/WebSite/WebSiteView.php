<?php
namespace Plinct\Cms\Http\View\Modules\Thing\CreativeWork\WebSite;

use Plinct\Cms\Domain\Entities\CreativeWork\WebSite;
use Plinct\Cms\Http\Support\SupportHttp;
use Plinct\Cms\Http\View\Component\ComponentFactory;
use Plinct\Cms\Http\View\Modules\Thing\CreativeWork\CreativeWorkView;

class WebSiteView extends CreativeWorkView
{
	/**
	 * @param array|null $data
	 * @return void
	 */
	public function index(array $data = null): void
	{
		// NAVBAR
		$this->addHeader(
			WebSiteComponentView::navbarMaster('webSite',3)
		);
		// MAIN
		$this->addMain(
			ComponentFactory::reactShell('webSite')->ready()
		);
	}

	/**
	 * @param array|null $data
	 * @return void
	 */
	public function edit(array $data = null): void
	{
		if ($data['status'] === false) {
			$this->warning($data['message']);
		}
		$webSiteValue = $data['data'][0];
		$webSite = new WebSite($webSiteValue);
		// NAVBAR
		$this->addHeader([
			WebSiteComponentView::navbarMaster('webSite',3),
			WebSiteComponentView::navbarWebSiteItem($webSite)
		]);
		// FORMS
		$this->addMain([
			SupportHttp::box()->simpleBox(
				WebSiteComponentView::formWebSite('update', $webSite), _('Edit webSite')),
				ComponentFactory::reactShell('webPage')->setIdHasPart($webSite->idthing)->ready()
		]);
	}

	public function new(array $data = null): void
	{
		// NAVBAR
		$this->addHeader(
			WebSiteComponentView::navbarMaster('webSite',3)
		);
		// FORM
		$this->addMain(
			SupportHttp::box()->simpleBox(
				WebSiteComponentView::formWebSite()
			)
		);
	}

}
