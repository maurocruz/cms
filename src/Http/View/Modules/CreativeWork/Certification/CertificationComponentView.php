<?php
namespace Plinct\Cms\Http\View\Modules\CreativeWork\Certification;

use Plinct\Cms\Http\Support\SupportHttp;
use Plinct\Cms\Http\View\Component\ComponentFactory;
use Plinct\Cms\Http\View\Component\Form\Form;
use Plinct\Cms\Http\View\Contracts\ModuleComponentViewInterface;
use Plinct\Cms\Http\View\Modules\CreativeWork\CreativeWorkComponentView;

class CertificationComponentView implements ModuleComponentViewInterface
{

	public static function navbar(array $querystrings = null): array
	{
		return ComponentFactory::navbar()
			->type('certification')
			->title(_("Certification"))
			->level(3)
			->newTab('/admin/certification', ComponentFactory::icon()->home())
			->newTab('/admin/certification/new',  ComponentFactory::icon()->plus())
			->search()
			->ready();
	}

	public static function navbarItem(string|array $name, string $id = null, array $querystrings = null): array
	{
		if (is_array($name)) {
			$typeBuilder = SupportHttp::typeBuilder($name);
			$name = $typeBuilder->getValue('name');
			$id = $typeBuilder->getId();
		}
		return ComponentFactory::navbar()
			->title(_($name))
			->level(4)
			->newTab("/admin/certification/edit/$id", ComponentFactory::icon()->home())
			->ready();
	}

	public static function navbarParent(string $name, string $id, string $nameParent, string $idparent, array $queryStrings = null): array
	{
		return [];
	}

	public static function form(Form $form, string $case = 'new', array $value = null): array
	{
		$about = $about ?? $value['about'] ?? null;
		$issuedBy = $value['issuedBy'] ?? null;
		$certificationStatus = $value['certificationStatus'] ?? null;
		$datePublished = isset($value['datePublished']) ? substr($value['datePublished'],0,10) : null;
		$expires = isset($value['expires']) ? substr($value['expires'],0,10) : null;
		$certificationIdentification = $value['certificationIdentification'] ?? null;
		// FORM
		$form->action("/admin/certification/$case")->method('post');
		$form->addMandatories(['issuedBy']);
		if (is_array($value) && $case !== 'new') {
			$typeBuilder = SupportHttp::typeBuilder($value);
			$idcertification = $typeBuilder->getId();
			$form->input('idcertification',(string) $idcertification, 'hidden');
		} elseif($about) {
			$form->input('action','redirectToSamePage', 'hidden');
		}
		// CREATIVE WORK
		$form = CreativeWorkComponentView::formFragment($form, $value, true);
		// certificationIdentification
		$form->fieldsetWithInput('certificationIdentification', $certificationIdentification, _('Certification identification'));
		// about
		$form->relationshipOneToOne('thing', _("About"), 'about', $about);
		// issuedBy
		$form->relationshipOneToOne('organization', _("Issued by"), 'issuedBy', $issuedBy);
		// certification status
		$form->fieldsetWithRadio('certificationStatus',['0'=>_('inactive'), '1'=>_('active')], $certificationStatus, _("Certification status"));
		// datePublished
		$form->fieldsetWithInput('datePublished', $datePublished, _("Date published"), 'date');
		// expíres
		$form->fieldsetWithInput('expires', $expires, _("Date expires"), 'date');
		// submit
		$form->submitButtonSend();
		if ($case === 'edit') {
			$form->submitButtonDelete('/admin/certification/delete');
		}
		return $form->ready();
	}

	public static function formFragment(Form $form, array $value = null, bool $isChildren = false): Form
	{
		return $form;
	}
}
