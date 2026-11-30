<?php
namespace Plinct\Cms\Http\View\Modules\Thing\Place;

use Plinct\Cms\Domain\Entities\Place\Place;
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

	public function new(array $data = null): void
	{
		// NAVBAR
		$this->addHeader(
			PlaceComponentView::navbarMaster('place',2)
		);
		// FORM
		$this->addMain([
			ComponentFactory::box()->simpleBox(
				PlaceComponentView::formPlace(),
				_('Create a new place'),
			)
		]);
	}

	public function edit(?array $data = []): void
	{
		$place = new Place($data);

		// NAVBAR
		$this->addHeader([
			PlaceComponentView::navbarMaster('place',2),
			PlaceComponentView::navbarThing($place)
		]);

		// FORMS
		$this->addMain([
			// FORM PLACE
			ComponentFactory::box()->simpleBox(PlaceComponentView::formPlace('update', $place), _('Place')),
			// GEO COORDINATES
			PlaceComponentView::reactShell('geoCoordinates')->setDataset('location', $place->idthing)->ready(),
			// IMAGE OBJECT
			PlaceComponentView::reactShell('imageObject')->setIdHasPart($place->idthing)->ready(),
			// REVIEW
			PlaceComponentView::reactShell('review')->setIdHasPart($place->idthing)->ready()
		]);
	}
}
