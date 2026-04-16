<?php
namespace Plinct\Cms\Http\View\Modules\CreativeWork\WebPage;

use Plinct\Cms\Http\Support\SupportHttp;
use Plinct\Cms\Http\View\Component\ComponentFactory;
use Plinct\Cms\Http\View\Modules\CreativeWork\CreativeWorkView;
use Plinct\Cms\Http\View\Modules\CreativeWork\WebSite\WebSiteComponent;
use Plinct\Cms\Http\View\Template\Template;

class WebPageEditView extends CreativeWorkView
{

	public function __construct(Template $template)
	{
		parent::__construct($template);

		$this->addHeader(
			WebSiteComponent::navbar()
		);
	}

	public function edit(array $data = null, array $queryParams =[]): void
	{
		if ($data['status'] === false) {
			$this->warning($data['message']);
		} else {
			$value = $data['data'][0];
			$typeBuilder = SupportHttp::typeBuilder($value);
			$isPartOf = $value['isPartOf'] ?? null;
			$querystrings = [];

			// NAVBAR PARENT
			if ($isPartOf) {
				$parentItem = $isPartOf[0];
				$typeBuilderIspartOf = SupportHttp::typeBuilder($parentItem);
				$querystrings = ['isPartOf'=> $typeBuilderIspartOf->getIdthing()];
				$this->addHeader(
					WebSiteComponent::navbarItem($typeBuilderIspartOf)
				);
			}
			// NAVBAR MASTER
			$this->addHeader(
				WebPageComponent::navbar($querystrings)
			);
			// NAVBAR ITEM
			$this->addHeader(
				WebPageComponent::navbarItem($typeBuilder)
			);

			// FORM
			$form = ComponentFactory::form("form-webPage", ['class' => 'form-basic form-webPage']);
			$this->addMain([
				ComponentFactory::box()->simpleBox(
					WebPageComponent::formWebPage($form, 'update', $value),
					_('Edit webPage')
				),
				ComponentFactory::reactShell('imageObject')->setIdHasPart($typeBuilder->getIdthing())->ready(),
				ComponentFactory::reactShell('propertyValue')->setIdHasPart($typeBuilder->getIdthing())->ready(),
				ComponentFactory::reactShell('webPageElement')->setIdHasPart($typeBuilder->getIdthing())->ready()
			]);
		}
	}
}
