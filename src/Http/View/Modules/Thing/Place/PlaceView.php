<?php
namespace Plinct\Cms\Http\View\Modules\Thing\Place;

use Plinct\Cms\Http\Support\SupportHttp;
use Plinct\Cms\Http\View\Component\ComponentFactory;
use Plinct\Cms\Http\View\Modules\Thing\ThingView;

class PlaceView extends ThingView
{

	public function index(array $data = null): void
	{
		// NAVBAR
		$this->addHeader(
			PlaceComponentView::navbarMaster('place',2)
		);

		// LIST PLACES
		$this->addMain(
			PlaceComponentView::listIndex('place')
		);
	}

	public function edit(?array $data = []): void
	{
		$typeBuilder = SupportHttp::typeBuilder($data);
		// NAVBAR
		$this->addHeader([
			PlaceComponentView::navbarMaster('place',2),
			PlaceComponentView::navbarItem($typeBuilder)
		]);

		// FORMS
		$this->addMain(
			ComponentFactory::box()->simpleBox([
				// FORM PLACE
				PlaceComponentView::formPlace('update', $typeBuilder),
				// GEO COORDINATES
				PlaceComponentView::reactShell('geoCoordinates')->setDataset('location', $typeBuilder->getIdthing())->ready(),
				// IMAGE OBJECT
				PlaceComponentView::reactShell('imageObject')->setIdHasPart($typeBuilder->getIdthing())->ready(),
				// REVIEW
				PlaceComponentView::reactShell('review')->setIdHasPart($typeBuilder->getIdthing())->ready(),
			], _('Place'))
		);
	}
}
