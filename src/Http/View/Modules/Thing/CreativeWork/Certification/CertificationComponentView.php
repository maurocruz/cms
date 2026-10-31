<?php
namespace Plinct\Cms\Http\View\Modules\Thing\CreativeWork\Certification;

use Plinct\Cms\Domain\Entities\CreativeWork\Certification;
use Plinct\Cms\Http\Support\SupportHttp;
use Plinct\Cms\Http\View\Modules\Thing\ThingComponentView;

class CertificationComponentView extends ThingComponentView
{
	public static function navbar(array $querystrings = null): array
	{
		return SupportHttp::navbar()
			->type('certification')
			->title(_("Certification"))
			->level(3)
			->newTab('/admin/certification', SupportHttp::icons()->home())
			->newTab('/admin/certification/new',  SupportHttp::icons()->plus())
			->search()
			->ready();
	}


	public static function formCertification(string $case = 'create', Certification $certification = null): array
	{
		$certification = $certification ?? new Certification();

		// FORM
		$form = parent::form('certification', $case);
		$form->addMandatories(['issuedBy']);

		if ($case === 'create') {
			$form->input('idcertification',$certification->id, 'hidden');
		} elseif ($certification->about) {
			$form->input('action','redirectToSamePage', 'hidden');
		}
		// THING
		$form = parent::formThing($form, $certification);
		// CREATIVE WORK
		//$form = CreativeWorkComponentView::formThing($form, $value, true);
		// certificationIdentification
		$form->fieldsetWithInput('certificationIdentification', $certification->certificationIdentification, _('Certification identification'));
		// about
		$form->relationshipOneToOne('thing', _("About"), 'about', $certification->about);
		// issuedBy
		$form->relationshipOneToOne('organization', _("Issued by"), 'issuedBy', $certification->issuedBy);
		// certification status
		$form->fieldsetWithRadio('certificationStatus',['0'=>_('inactive'), '1'=>_('active')], $certification->certificationStatus, _("Certification status"));
		// datePublished
		$form->fieldsetWithInput('datePublished', $certification->datePublished, _("Date published"), 'date');
		// expíres
		$form->fieldsetWithInput('expires', $certification->expires, _("Date expires"), 'date');
		// submit
		$form->submitButtonSend();
		if ($case === 'update') {
			$form->submitButtonDelete('/admin/certification/delete');
		}
		return $form->ready();
	}
}
