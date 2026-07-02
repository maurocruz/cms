<?php

namespace Plinct\Cms\Http\View\Modules\Thing\Place;

use Plinct\Cms\Domain\Entities\Place\Place;
use Plinct\Cms\Http\View\Modules\Thing\ThingComponentView;

class PlaceComponentView extends ThingComponentView
{

	public static function formPlace(string $case = 'create', Place $place = null): array
	{
		$place = $place ?? new Place();

		$form = parent::form('place', $case);

		if ($case == 'update') {
			$form->input('idplace', $place->id, 'hidden');
			$form->input('idthing', $place->idthing, 'hidden');
		}
		// THING FORM
		$form = parent::formThing($form, $place);
		// KEYWORDS
		$form->fieldsetWithInput('keywords',$place->keywords,_("Keywords"));
		// PUBLIC ACCESS
		$form->fieldsetWithRadio('publicAccess',[_('No'), _('Yes')], $place->publicAccess ? 1 : 0 , _('Public access'));
		// submit
		$form->submitButtonSend();
		if ($case == 'update') {
			$form->submitButtonDelete('/admin/place/erase');
		}
		return $form->ready();
	}
}
