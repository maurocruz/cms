<?php
namespace Plinct\Cms\Http\View\Modules\Thing\Organization;

use Plinct\Cms\Domain\Entities\Organization\Organization;
use Plinct\Cms\Http\Support\SupportHttp;
use Plinct\Cms\Http\View\Component\ComponentFactory;
use Plinct\Cms\Http\View\Component\Form\Form;
use Plinct\Cms\Http\View\Modules\Thing\ThingComponentView;

class OrganizationComponentView extends ThingComponentView
{
	public static function navbarMasterOrganization(): array
	{
		return parent::navbarMaster('organization', 2, ['/admin/localBusiness'=>_('LocalBusiness')]);
	}

	public static function navbarItemOrganization(Organization $organization): array
	{
		$tabs = [
			"/admin/localBusiness?organization=$organization->idthing" => _('LocalBusiness'),
			"/admin/service?provider=$organization->idthing" => _('Services'),
			"/admin/product?manufacturer=$organization->idthing" => _('Products'),
			"/admin/order?seller=$organization->idthing" => _('Orders'),
			"/admin/role?refererType=Organization&refererName=$organization->name&refererId=$organization->id&refererIdthing=$organization->idthing" => _('Members'),
		];
		return parent::navbarThing($organization, 3, $tabs);
	}

	public static function formOrganization(string $case = 'create', Organization $organization = null): array
	{
		$organization = $organization ?? new Organization();
		$form = SupportHttp::form("form-organization", ["class" => "form-basic form-organization"]);
		$form->action("/admin/organization/$case")->method("post");
		// HIDDEN
		if ($case == "update" && $organization != null) {
			$form->input("idorganization", $organization->id, 'hidden');
			$form->input("thing", $organization->idthing, 'hidden');
		}
		// THING
		$form = self::formOrganizationFragment($form, $organization);
		//submit
		$form->submitButtonSend();
		if ($case == "update") $form->submitButtonDelete('/admin/organization/delete');
		return $form->ready();
	}

	protected static function formOrganizationFragment(Form $form, Organization $organization, bool $isChildren = false): Form
	{
		// THING
		$form = parent::formThing($form, $organization);

		// Expandig box
		if ($isChildren) {
			$form->content(ComponentFactory::box()->expandingBoxWithoutContent(_("Organization"), "form-organization"));
		}

		// legal name
		$form->fieldsetWithInput("legalName", $organization->legalName, _("Legal Name"));
		// tax id
		$form->fieldsetWithInput("taxId", $organization->taxId, _("Tax Id"));
		// location
		$form->relationshipOneToOne('place',_('Place'), 'location', $organization->location ?? null);
		// has offered a catalog
		$form->fieldsetWithInput("hasOfferCatalog", $organization->hasOfferCatalog ?? null, _("Has offer catalog"));

		if ($isChildren) {
			$form->content("</div>");
		}

		return $form;
	}
}
