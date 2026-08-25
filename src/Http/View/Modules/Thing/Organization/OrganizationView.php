<?php
namespace Plinct\Cms\Http\View\Modules\Thing\Organization;

use Plinct\Cms\Domain\Entities\Organization\Organization;
use Plinct\Cms\Http\Support\SupportHttp;
use Plinct\Cms\Http\View\Component\ComponentFactory;
use Plinct\Cms\Http\View\Modules\Thing\ThingView;

class OrganizationView extends ThingView
{

	public function index(array $data = null): void
	{
		// NAVBAR
		$this->addHeader(
			OrganizationComponentView::navbarMasterOrganization()
		);
		// LIST ITEMS
		$this->addMain(
			ComponentFactory::reactShell('organization')->ready()
		);
	}

	public function edit(array $data = null): void
	{
		if (isset($data[0])) {
			$value = $data[0];
			$organization = new Organization($value);
			// NAVBAR MASTER
			$this->addHeader([
				OrganizationComponentView::navbarMasterOrganization(),
				OrganizationComponentView::navbarItemOrganization($organization)
			]);
			// FORMS
			$this->addMain([
				// FORM  ORGANIZATION
				SupportHttp::box()->simpleBox(OrganizationComponentView::formOrganization('update', $organization),_("Edit Organization")),
				// CONTACT POINT
				SupportHttp::reactShell('contactPoint')->setIdHasPart($organization->idthing)->ready(),
				// PLACE
				SupportHttp::reactShell('geoCoordinates')->setDataset('location',$organization->location)->ready(),
				// CREATIVE WORK
				SupportHttp::reactShell('creativeWork')->setIdHasPart($organization->idthing)->ready()
			]);
		} else {
			$this->warning('No organization selected.');
		}
	}

	public function new(array $data = null): void
	{
		// NAVBAR
		$this->addHeader(
			OrganizationComponentView::navbarMasterOrganization()
		);
		// FORM
		$this->addMain(
			SupportHttp::box()->simpleBox(OrganizationComponentView::formOrganization(),_("New Organization"))
		);
	}
}
