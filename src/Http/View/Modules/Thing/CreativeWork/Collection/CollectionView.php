<?php
namespace Plinct\Cms\Http\View\Modules\Thing\CreativeWork\Collection;

use Plinct\Cms\Http\View\Component\ComponentFactory;
use Plinct\Cms\Http\View\Modules\Thing\CreativeWork\CreativeWorkView;
use Plinct\Cms\Support\Support;

class CollectionView extends CreativeWorkView
{

	public function index(array $data = null): void
	{
		// NAVBAR
		$this->addHeader(
			CollectionComponentView::navbar()
		);
		$this->addMain(
			ComponentFactory::reactShell('collection')->setColumnsTable(['@type'=>_('Types')])->ready()
		);
	}

	public function new(array $data = null): void
	{
		$form = ComponentFactory::form('form-collection',['class'=>'form-basic form-collection']);
		$this->addMain(
			ComponentFactory::box()->simpleBox(CollectionComponentView::form($form),_('New collection'))
		);
	}

	public function edit(array $data = null): void
	{
		$typeBuilder = Support::typeBuilder($data);
		$idthing = $typeBuilder->getIdthing();

		// NAVBAR ITEM
		$this->addHeader(
			CollectionComponentView::navbarItem($typeBuilder)
		);

		// FORM COLLECTION
		$form = ComponentFactory::form('form-collection',['class'=>'form-basic form-collection']);
		$this->addMain(
			ComponentFactory::box()->simpleBox(CollectionComponentView::form($form,'edit',$data),_('Edit collection'))
		);

		// HAS PART REACT
		$this->addMain(
			ComponentFactory::reactShell('collection')->setProperty('hasPart')->setIdHasPart($idthing)->ready()
		);
	}
}
