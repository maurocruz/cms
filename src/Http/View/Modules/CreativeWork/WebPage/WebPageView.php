<?php
namespace Plinct\Cms\Http\View\Modules\CreativeWork\WebPage;

use Plinct\Cms\Http\Support\SupportHttp;
use Plinct\Cms\Http\View\Component\ComponentFactory;
use Plinct\Cms\Http\View\Modules\CreativeWork\WebSite\WebSiteComponent;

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
			WebPageComponent::navbar($queryParams)
		);

		$this->addMain(
			ComponentFactory::reactShell('webPage')->setIdHasPart($idIsPartOf)->ready()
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
			WebPageComponent::navbar($queryParams)
		);

		$form = ComponentFactory::form("form-webPage", ['class' => 'form-basic form-webPage']);
		$this->addMain(
			ComponentFactory::box()->simpleBox(
				WebPageComponent::formWebPage($form, 'create', $webSiteValue),
				_('New webPage')
			)
		);
	}
}
