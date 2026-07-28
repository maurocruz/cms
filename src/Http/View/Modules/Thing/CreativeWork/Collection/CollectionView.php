<?php
namespace Plinct\Cms\Http\View\Modules\Thing\CreativeWork\Collection;

use Plinct\Cms\Domain\Entities\CreativeWork\Collection;
use Plinct\Cms\Http\View\Component\ComponentFactory;
use Plinct\Cms\Http\View\Modules\Thing\CreativeWork\CreativeWorkView;

class CollectionView extends CreativeWorkView
{

	public function index(array $data = null): void
	{
		// NAVBAR
		$this->addHeader(
			CollectionComponentView::navbarMaster('Collection',3)
		);
		$this->addMain(
			ComponentFactory::reactShell('collection')->setColumnsTable(['@type'=>_('Types')])->ready()
		);
	}

	public function new(array $data = null): void
	{
		// NAVBAR
		$this->addHeader(
			CollectionComponentView::navbarMaster('Collection',3)
		);
		$this->addMain(
			ComponentFactory::box()->simpleBox(CollectionComponentView::formCollection(),_('New collection'))
		);
	}

	public function edit(array $data = null): void
	{
		$collection = new Collection($data);

		// NAVBAR
		$this->addHeader([
			CollectionComponentView::navbarMaster('Collection',3),
			CollectionComponentView::navbarThing($collection)
		]);

		$this->addMain([
			// FORM COLLECTION
			ComponentFactory::box()->simpleBox(CollectionComponentView::formCollection('update',$collection),_('Edit collection')),
			// HAS PART REACT
			ComponentFactory::reactShell('creativeWork')->setProperty('hasPart')->setIdHasPart($collection->idthing)->ready(),
			// IMAGES
			ComponentFactory::reactShell('imageObject')->setIdHasPart($collection->idthing)->ready()
		]);
	}
}
