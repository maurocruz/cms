<?php
namespace Plinct\Cms\Http\View\Modules\Thing\CreativeWork\WebSite;

use Plinct\Cms\Http\Support\SupportHttp;
use Plinct\Cms\Http\View\Component\ComponentFactory;
use Plinct\Cms\Http\View\Modules\Thing\CreativeWork\CreativeWorkView;
use Plinct\Cms\Http\View\Template\Template;

class WebSiteView extends CreativeWorkView
{
	public function __construct(Template $template)
	{
		parent::__construct($template);

		$this->addHeader(
			WebSiteComponent::navbar()
		);
	}

	/**
	 * @param array|null $data
	 * @return void
	 */
	public function index(array $data = null): void
	{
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
		$typeBuilder = SupportHttp::typeBuilder($webSiteValue);
		// NAVBAR
		$this->addHeader(
			WebSiteComponent::navbarItem($typeBuilder)
		);

		$form = SupportHttp::form('form-webSite',['class'=>'form-basic form-webSite']);
		$this->addMain([
			SupportHttp::box()->simpleBox(WebSiteComponent::formWebSite($form, 'update', $webSiteValue), _('Edit webSite')),
			ComponentFactory::reactShell('webPage')->setIdHasPart($typeBuilder->getIdthing())->ready()
		]);
	}

	public function new(array $data = null): void
	{
		$form = SupportHttp::form('form-webSite',['class'=>'form-basic form-webSite']);
		$this->addMain(
			SupportHttp::box()->simpleBox(WebSiteComponent::formWebSite($form),_('New webSite'))
		);
	}

}
