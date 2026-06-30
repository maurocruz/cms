<?php
namespace Plinct\Cms\Http\View\Modules\Thing\Event;

use Plinct\Cms\Domain\Entities\Event\Event;
use Plinct\Cms\Http\View\Modules\Thing\ThingComponentView;

class EventComponentView extends ThingComponentView
{

	/**
	 * @param string $case
	 * @param Event|null $event
	 * @return array
	 */
	public static function formEvent(string $case = "create", Event $event = null): array
	{
		$event = $event ?? new Event();
		// VARS
		$startDate = isset($event->startDate) ? substr($event->startDate, 0, 10) : null;
		$startTime = isset($event->startDate) ? substr($event->startDate, 11) : null;
		$endDate = isset($event->endDate) ? substr($event->endDate, 0, 10) : null;
		$endTime = isset($event->endDate) ? substr($event->endDate, 11) : null;
		// FROM
		$form = parent::form('event', $case);
		$form->addMandatories(['startDate','endDate','location']);
		// HIDDENS
		if ($case == "update") {
			$form->input('idevent', $event->id, 'hidden');
		}
		// THING
		$form = parent::formThing($form, $event);
		// START DATE
		$form->fieldsetWithInput('startDate', $startDate, _("Start date"), "date");
		$form->fieldsetWithInput('startTime', $startTime, _("Start time"), "time");
		// END DATE
		$form->fieldsetWithInput('endDate', $endDate, _("End date"), "date");
		$form->fieldsetWithInput('endTime', $endTime, _("End time"), "time");
		// LOCATION
		$form->relationshipOneToOne('place', _('Place'),'location', $event->location);
		// ORGANIZER
		$form->relationshipOneToOne('organization,person',_('Organizer'),'organizer',$event->organizer);
		// SUPER EVENT
		$form->relationshipOneToOne('event',_('Super event'),'superEvent', $event->superEvent);
		// BUTTONS
		$form->submitButtonSend();
		if ($case == "update") $form->submitButtonDelete("/admin/event/delete");
		// READY
		return $form->ready();
	}
}
