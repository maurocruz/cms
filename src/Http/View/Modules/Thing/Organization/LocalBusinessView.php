<?php
namespace Plinct\Cms\Http\View\Modules\Thing\Organization;

use Plinct\Cms\Domain\Entities\Organization\LocalBusiness;
use Plinct\Cms\Http\View\Component\ComponentFactory;

class LocalBusinessView extends OrganizationView
{
	public function index(array $data = null): void
	{
		// NAVBAR
		$this->addHeader([
			LocalBusinessComponentView::navbarMasterOrganization(),
			LocalBusinessComponentView::navbarMaster('LocalBusiness', 2)
		]);
		// LIST ITEMS
		$this->addMain(
			ComponentFactory::reactShell('localBusiness')->ready()
		);
	}

	public function edit(array $data = null): void
	{
		$localBusiness = new LocalBusiness($data);
		// NAVBAR
		$this->addHeader([
			LocalBusinessComponentView::navbarMasterOrganization(),
			LocalBusinessComponentView::navbarMaster('localBusiness', 3),
			LocalBusinessComponentView::navbarThing($localBusiness)
		]);
		// FORM
		$this->addMain([
			ComponentFactory::box()->simpleBox(
				LocalBusinessComponentView::formLocalBusiness('update',$localBusiness),
				_('Edit LocalBusiness')
			),
			ComponentFactory::reactShell('contactPoint')->setIdHasPart($localBusiness->idthing)->ready(),
			ComponentFactory::reactShell('geoCoordinates')->setDataset('location',$localBusiness->location)->ready(),
			ComponentFactory::reactShell('creativeWork')->setIdHasPart($localBusiness->idthing)->ready(),
			ComponentFactory::reactShell('review')->setIdHasPart($localBusiness->idthing)->ready(),
		]);
	}

	public function new(array $data = null): void
	{
		// NAVBAR
		$this->addHeader([
			LocalBusinessComponentView::navbarMasterOrganization(),
			LocalBusinessComponentView::navbarMaster('LocalBusiness', 3)
		]);
		// FORM
		$this->addMain(
			ComponentFactory::box()->simpleBox(
				LocalBusinessComponentView::formLocalBusiness(),
				_('Add new LocalBusiness')
			)
		);
	}
}
