<?php
namespace Plinct\Cms\Http\View\Modules\Thing\Event;

use Plinct\Cms\Http\Support\SupportHttp;
use Plinct\Cms\Http\View\Component\ComponentFactory;
use Plinct\Cms\Http\View\Modules\Thing\ThingComponentView;
use Plinct\Cms\Http\View\Modules\Thing\ThingView;
use Plinct\Cms\Support\Support;

class EventView extends ThingView
{
	public function index(array $data = null): void
	{
		$this->addHeader(
			ThingComponentView::navbarMaster('Event', 2)
		);

		$this->addMain(
			ComponentFactory::reactShell('event')->ready()
		);
	}

	public function new(array $data = null): void
	{
		$this->addHeader(
			ThingComponentView::navbarMaster('Event', 2)
		);
	}

	public function edit(array $data = null): void
	{
		if (empty($data) || empty($data[0])) {
			$this->warning('No data');
		} else {
			$this->addHeader(
				ThingComponentView::navbarMaster('Event', 2)
			);
			$value = $data[0];
			$eventTypeBuilder = Support::typeBuilder($value);
			$idevent = $eventTypeBuilder->getId();
			$thingId = $eventTypeBuilder->getIdthing();
			$value['idevent'] = $idevent;
			// NAVBAR ITEM
			$this->addHeader(
				ThingComponentView::navbarItem($eventTypeBuilder)
			);
			// FORM
			$this->addMain([
				// FORM EVENT
				SupportHttp::box()->simpleBox( EventComponentView::formEvent('update', $value), _('Edit event') ),
				// ADDITIONAL TYPE
				SupportHttp::reactShell('event')->setProperty('additionalType')->setIdHasPart($thingId)->ready(),
				// IMAGE OBJECT
				SupportHttp::reactShell('imageObject')->setIdHasPart($thingId)->ready()
			]);
		}
	}
}
