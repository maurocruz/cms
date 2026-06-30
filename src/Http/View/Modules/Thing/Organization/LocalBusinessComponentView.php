<?php
namespace Plinct\Cms\Http\View\Modules\Thing\Organization;


use Plinct\Cms\Domain\Entities\Organization\LocalBusiness;

class LocalBusinessComponentView extends OrganizationComponentView
{

	public static function formLocalBusiness(string $case = 'create', LocalBusiness $localBusiness = null): array
	{
		$localBusiness = $localBusiness ?? new LocalBusiness();

		$form = parent::form('localBusiness', $case);

		// THING
		$form = parent::formOrganizationFragment($form, $localBusiness, true);

		// OPENING HOURS
		$form->fieldsetWithInput('openingHours', $localBusiness->openingHours, _('Opening hours'));
		// PAYMENT ACCEPTED
		$form->fieldsetWithInput('paymentAccepted', $localBusiness->paymentAccepted, _('Payment accepted'));

		$form->submitButtonSend();
		if ($case == 'update') {
			$form->submitButtonDelete('/admin/localBusiness/delete');
		}

		return $form->ready();
	}
}
