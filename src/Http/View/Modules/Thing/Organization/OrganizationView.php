<?php
namespace Plinct\Cms\Http\View\Modules\Thing\Organization;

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
		// NAVBAR MASTER
		$this->addHeader(
			OrganizationComponentView::navbarMasterOrganization()
		);
		// NAVBAR ITEM
		if (empty($data)) {
			$this->warning('No organization selected.');
		} else {
			$value = $data[0];
			$typeBuilder = SupportHttp::typeBuilder($value);
			$value['thing'] = $typeBuilder->getIdthing();
			$value['idorganization'] = $typeBuilder->getId();
			$value['type'] = $typeBuilder->getType();
			$location = $value['location'] ?? null;
			// NAVBAR ITEM
			$this->addHeader(
				OrganizationComponentView::navbarItemOrganization($typeBuilder)
			);

			// FORMS
			$this->addMain([
				// FORM  ORGANIZATION
				SupportHttp::box()->simpleBox(OrganizationComponentView::formOrganization('update', $value),_("Edit Organization")),
				// CONTACT POINT
				SupportHttp::reactShell('contactPoint')->setIdHasPart($value['thing'])->ready(),
				// PLACE
				SupportHttp::reactShell('geoCoordinates')->setDataset('location',$location)->ready(),
				// CREATIVE WORK
				SupportHttp::reactShell('creativeWork')->setIdHasPart($value['thing'])->ready()
			]);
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
