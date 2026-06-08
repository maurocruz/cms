<?php
namespace Plinct\Cms\Http\View\Modules\Thing\Organization;

use Plinct\Cms\Http\Support\SupportHttp;
use Plinct\Cms\Http\View\Modules\Thing\ThingComponentView;
use Plinct\Tool\TypeBuilder;

class OrganizationComponentView extends ThingComponentView
{

	public static function navbarMasterOrganization(): array
	{
		return parent::navbarMaster('Organization', 2, ['/admin/localBusiness'=>_('LocalBusiness')]);
	}

	public static function navbarItemOrganization(TypeBuilder $typeBuilder): array
	{
		$thing = $typeBuilder->getIdthing();
		$name = $typeBuilder->getValue('name');
		$id = $typeBuilder->getId();
		$tabs = [
			"/admin/localBusiness?organization=$thing" => _('LocalBusiness'),
			"/admin/service?provider=$thing" => _('Services'),
			"/admin/product?manufacturer=$thing" => _('Products'),
			"/admin/order?seller=$thing" => _('Orders'),
			"/admin/role?refererType=Organization&refererName=$name&refererId=$id&refererIdthing=$thing" => _('Members'),
		];
		return parent::navbarItem($typeBuilder, 3, $tabs);
	}

	public static function formOrganization(string $case = 'create', $value = null): array
	{
		$form = SupportHttp::form("form-organization", ["class" => "form-basic form-organization"]);
		$form->action("/admin/organization/$case")->method("post");
		// HIDDEN
		if ($case == "update" && $value != null) {
			$form->input("idorganization", $value['idorganization'], 'hidden');
			$form->input("thing", $value['thing'], 'hidden');
		}
		$legalName = $value['legalName'] ?? null;
		$taxId = $value['taxId'] ?? null;
		$location = $value['location'] ?? null;
		$hasOfferCatalog = $value['hasOfferCatalog'] ?? null;
		// THING
		$form = parent::formThing($form, $value);
		// legal name
		$form->fieldsetWithInput("legalName", $legalName, _("Legal Name"));
		// tax id
		$form->fieldsetWithInput("taxId", $taxId, _("Tax Id"));
		// location
		$form->relationshipOneToOne('place',_('Place'), 'location', $location ?? null);
		// has offered a catalog
		$form->fieldsetWithInput("hasOfferCatalog", $hasOfferCatalog ?? null, _("Has offer catalog"));
		//submit
		$form->submitButtonSend();
		if ($case == "edit") $form->submitButtonDelete('/admin/organization/delete');
		return $form->ready();
	}
}
