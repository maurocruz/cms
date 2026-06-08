<?php

namespace Plinct\Cms\Http\View\Modules\Thing\Place;

use Plinct\Cms\Http\View\Modules\Thing\ThingComponentView;
use Plinct\Tool\TypeBuilder;

class PlaceComponentView extends ThingComponentView
{

	public static function formPlace(string $case = 'create', TypeBuilder $typeBuilder = null): array
	{
		$form = parent::form('place', $case);
		if ($typeBuilder && $case == 'update') {
			$form->input('idplace', $typeBuilder->getId(), 'hidden');
			$form->input('idthing', $typeBuilder->getIdthing(), 'hidden');
		}
		// THING FORM
		$form = parent::formThing($form, $typeBuilder->getData());
		// KEYWORDS
		$form->fieldsetWithInput('keywords',$typeBuilder->getValue('keywords'),_("Keywords"));
		// PUBLIC ACCESS
		$form->fieldsetWithRadio('publicAccess',[_('No'), _('Yes')],$typeBuilder->getValue('publicAccess') ? 1 : 0 , _('Public access'));
		// submit
		$form->submitButtonSend();
		if ($case == 'edit') {
			$form->submitButtonDelete('/admin/place/erase');
		}
		return $form->ready();
	}
}
