<?php
namespace Plinct\Cms\Http\View\Modules\Thing\CreativeWork\WebPageElement;

use Plinct\Cms\Domain\Entities\CreativeWork\WebPage;
use Plinct\Cms\Domain\Entities\CreativeWork\WebPageElement;
use Plinct\Cms\Domain\Entities\CreativeWork\WebSite;
use Plinct\Cms\Http\Support\SupportHttp;
use Plinct\Cms\Http\View\Component\ComponentFactory;
use Plinct\Cms\Http\View\Modules\Thing\CreativeWork\CreativeWorkView;
use Plinct\Cms\Http\View\Modules\Thing\CreativeWork\WebPage\WebPageComponentView;
use Plinct\Cms\Http\View\Modules\Thing\CreativeWork\WebSite\WebSiteComponentView;

class WebPageElementView extends CreativeWorkView
{

	public function index(array $data = null, array $queryParams = []): void
	{
		// NAVBAR PARENT
		$webPageData = $data['isPartOf'] ?? null;
		if ($webPageData) {
			$webPage = $webPageData[0];
			$webSiteData = $webPage['isPartOf'] ?? null;
			// NAVBAR WEBSITE
			if ($webSiteData) {
				$webSite = $webSiteData[0];
				$webSiteTypeBuilder = SupportHttp::typeBuilder($webSite);
				$webSiteIdthing = $webSiteTypeBuilder->getIdthing();
				$this->addHeader([
					WebSiteComponentView::navbar(),
					WebSiteComponentView::navbarItem($webSiteTypeBuilder),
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

	public function edit(array $data = null, array $queryParams =[]): void
	{
		$webPageElement = new WebPageElement($data);
		// PARENTS NAVBAR
		$isPartOf = $data['isPartOf'] ?? null;
		$level = 2;
		if ($isPartOf) {
			$webPageValue = $isPartOf[0];
			$webPage = new WebPage($webPageValue);
			$webPageIsPartOf = $webPageValue['isPartOf'] ?? null;
			// WEBSITE NAVBAR
			if ($webPageIsPartOf) {
				$webSiteValue = $webPageIsPartOf[0];
				$webSite = new WebSite($webSiteValue);
				$this->addHeader([
					WebSiteComponentView::navbarMaster('webSite', $level),
					WebSiteComponentView::navbarWebSiteItem($webSite, ++$level)
				]);
			}
			// NAVBAR WEB PAGE
			$this->addHeader([
				WebPageComponentView::navbarThing($webPage, ++$level)
			]);
		}

		// NAVBAR WEB PAGE ELEMENT
		$this->addHeader(
			WebPageElementComponent::navbarThing($webPageElement, ++$level)
		);

		// FORM
		// HAS PART
		$this->addMain([
			ComponentFactory::box()->simpleBox(
				WebPageElementComponent::formWebPageElement('update', $webPageElement),
				_('Edit webPageElement')
			),
			ComponentFactory::reactShell('propertyValue')->setIdHasPart($webPageElement->idthing)->ready(),
			ComponentFactory::reactShell('imageObject')->setIdHasPart($webPageElement->idthing)->ready(),
		]);
	}
}
