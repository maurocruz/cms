<?php
namespace Plinct\Cms\Http\View\Modules\Thing\Event;

use Plinct\Cms\Http\Support\SupportHttp;
use Plinct\Cms\Http\View\Modules\Thing\ThingComponentView;

class EventComponentView
{

	/**
	 * @param string $case
	 * @param array|null $value
	 * @return array
	 */
	public static function formEvent(string $case = "create", array $value = null): array
	{
		$idevent = $value['idevent'] ?? null;

		// VARS
		$startDate = isset($value['startDate']) ? substr($value['startDate'], 0, 10) : null;
		$startTime = isset($value['startDate']) ? substr($value['startDate'], 11) : null;
		$endDate = isset($value['endDate']) ? substr($value['endDate'], 0, 10) : null;
		$endTime = isset($value['endDate']) ? substr($value['endDate'], 11) : null;
		$location = $value['location'] ?? null;
		$organizer = $value['organizer'] ?? null;
		$superEvent = $value['superEvent'] ?? null;
		// FROM
		$form = SupportHttp::form("form-event",["class"=>"form-basic form-event"]);
		$form->action("/admin/event/$case")->method("post");
		$form->setIdform("form-event-".($idevent ?? "new"));
		$form->addMandatories(['startDate','endDate','location']);
		// HIDDENS
		if ($case == "update") {
			$form->input('idevent', $idevent, 'hidden');
		}
		// THING
		$form = ThingComponentView::formThing($form, $value);
		// START DATE
		$form->fieldsetWithInput('startDate', $startDate, _("Start date"), "date");
		$form->fieldsetWithInput('startTime', $startTime, _("Start time"), "time");
		// END DATE
		$form->fieldsetWithInput('endDate', $endDate, _("End date"), "date");
		$form->fieldsetWithInput('endTime', $endTime, _("End time"), "time");
		// LOCATION
		$form->relationshipOneToOne('place', _('Place'),'location', $location);
		// ORGANIZER
		$form->relationshipOneToOne('organization,person',_('Organizer'),'organizer',$organizer);
		// SUPER EVENT
		$form->relationshipOneToOne('event',_('Super event'),'superEvent', $superEvent);
		// BUTTONS
		$form->submitButtonSend();
		if ($case == "edit") $form->submitButtonDelete("/admin/event/erase");
		// READY
		return $form->ready();
	}
}
