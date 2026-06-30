<?php
namespace Plinct\Cms\Http\View\Modules\Thing\Event;

use Plinct\Cms\Domain\Entities\Event\Event;
use Plinct\Cms\Http\Support\SupportHttp;
use Plinct\Cms\Http\View\Component\ComponentFactory;
use Plinct\Cms\Http\View\Modules\Thing\ThingComponentView;
use Plinct\Cms\Http\View\Modules\Thing\ThingView;

class EventView extends ThingView
{
	/**
	 * @param array|null $data
	 * @return void
	 */
	public function index(array $data = null): void
	{
		$this->addHeader(
			ThingComponentView::navbarMaster('Event', 2)
		);

		$this->addMain(
			ComponentFactory::reactShell('event')->ready()
		);
	}

	/**
	 * @param array|null $data Optional data to be used during the creation of a new event.
	 * @return void
	 */
	public function new(array $data = null): void
	{
		// NAVBAR
		$this->addHeader(
			ThingComponentView::navbarMaster('Event', 2)
		);
		// FORM
		$this->addMain(
			SupportHttp::box()->simpleBox( EventComponentView::formEvent(), _('New event') )
		);
	}

	/**
	 * @param array|null $data
	 * @return void
	 */
	public function edit(array $data = null): void
	{
		if (empty($data) || empty($data[0])) {
			$this->warning('No data');
		} else {
			$this->addHeader(
				ThingComponentView::navbarMaster('Event', 2)
			);
			$value = $data[0];
			$event = new Event($value);
			// NAVBAR ITEM
			$this->addHeader(
				ThingComponentView::navbarThing($event)
			);
			// FORM
			$this->addMain([
				// FORM EVENT
				SupportHttp::box()->simpleBox( EventComponentView::formEvent('update', $event), _('Edit event') ),
				// ADDITIONAL TYPE
				SupportHttp::reactShell('event')->setProperty('additionalType')->setIdHasPart($event->idthing)->ready(),
				// IMAGE OBJECT
				SupportHttp::reactShell('imageObject')->setIdHasPart($event->idthing)->ready()
			]);
		}
	}
}
