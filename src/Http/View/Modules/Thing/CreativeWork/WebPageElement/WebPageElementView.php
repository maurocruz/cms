<?php
namespace Plinct\Cms\Http\View\Modules\Thing\CreativeWork\WebPageElement;

use Plinct\Cms\Http\Support\SupportHttp;
use Plinct\Cms\Http\View\Component\ComponentFactory;
use Plinct\Cms\Http\View\Modules\Thing\CreativeWork\CreativeWorkView;
use Plinct\Cms\Http\View\Modules\Thing\CreativeWork\WebPage\WebPageComponentView;
use Plinct\Cms\Http\View\Modules\Thing\CreativeWork\WebSite\WebSiteComponent;

class WebPageElementView extends CreativeWorkView
{

	public function index(array $data = null, array $queryParams = []): void
	{
		if ($data['status'] === false) {
			$this->warning($data['message']);
		} else {
			// NAVBAR PARENT
			$data = $data['data'];
			$webPageData = $data['isPartOf'] ?? null;
			if ($webPageData) {
				$webPage = $webPageData[0];
				$webSiteData = $webPage['isPartOf'] ?? null;
				// NAVBAR WEB SITE
				if ($webSiteData) {
					$webSite = $webSiteData[0];
					$webSiteTypeBuilder = SupportHttp::typeBuilder($webSite);
					$webSiteIdthing = $webSiteTypeBuilder->getIdthing();
					$this->addHeader([
						WebSiteComponent::navbar(),
						WebSiteComponent::navbarItem($webSiteTypeBuilder),
					]);
				}
				// NAVBAR WEB PAGE
				$webPageTypeBuilder = SupportHttp::typeBuilder($webPage);
				$webPageIdthing = $webPageTypeBuilder->getIdthing();
				$this->addHeader([
					WebPageComponentView::navbar(['isPartOf' => $webSiteIdthing ?? null]),
					WebPageComponentView::navbarItem($webPageTypeBuilder),
				]);
			}

			$this->addMain(
				ComponentFactory::reactShell('webPageElement')->setIdIsPartOf($webPageIdthing ?? null)->ready()
			);
		}
	}

	public function edit(array $data = null, array $queryParams =[]): void
	{
		if ($data['status'] === false) {
			$this->warning($data['message']);
		}
		$webPageElementValue = $data['data'][0];
		$webPageElementTypeBuilder = SupportHttp::typeBuilder($webPageElementValue);
		$this->idthing = $webPageElementTypeBuilder->getIdthing();

		// PARENTS NAVBAR
		$isPartOf = $webPageElementValue['isPartOf'] ?? null;
		if ($isPartOf) {
			$webPageValue = $isPartOf[0];
			$webPageTypeBuilder = SupportHttp::typeBuilder($webPageValue);
			$webPageIsPartOf = $webPageValue['isPartOf'] ?? null;
			// WEBSITE NAVBAR
			if ($webPageIsPartOf) {
				$webSiteValue = $webPageIsPartOf[0];
				$webSiteTypeBuilder = SupportHttp::typeBuilder($webSiteValue);
				$this->addHeader([
					WebSiteComponent::navbar(),
					WebSiteComponent::navbarItem($webSiteTypeBuilder)
				]);
			}
			// NAVBAR WEB PAGE
			$this->addHeader([
				WebPageComponentView::navbarItem($webPageTypeBuilder)
			]);
		}

		// NAVBAR WEB PAGE ELEMENT
		$this->addHeader(WebPageElementComponent::navbarItem($webPageElementTypeBuilder));

		// FORM
		$form = ComponentFactory::form('form-webPageElement', ['class'=>'form-basic form-webPageElement']);
		// HAS PART
		$this->addMain([
			ComponentFactory::box()->simpleBox(
				WebPageElementComponent::formWebPageElement($form, 'update', $webPageElementValue),
				_('Edit webPageElement')
			),
			ComponentFactory::reactShell('propertyValue')->setIdHasPart($this->idthing)->ready(),
			ComponentFactory::reactShell('imageObject')->setIdHasPart($this->idthing)->ready(),
		]);
	}
}
