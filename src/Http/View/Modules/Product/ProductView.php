<?php
namespace Plinct\Cms\Http\View\Modules\Product;

use Plinct\Cms\Http\View\Component\ComponentFactory;
use Plinct\Cms\Http\View\Modules\Thing\ThingView;
use Plinct\Cms\Support\Support;

class ProductView extends ThingView
{

	public function index(array $data = null): void
	{
		// NAVBAR
		$this->addHeader(ProductComponentView::navbar());

		// CONTENT MAIN
		$this->addMain(
			ComponentFactory::reactShell('product')->ready()
		);
	}

	public function new(array $data = null): void
	{
		// NAVBAR
		$this->addHeader(ProductComponentView::navbar());

		$this->type = 'product';
		$form = ComponentFactory::form("form-product",['class'=>'form-basic form-product']);
		$this->addMain([
			ComponentFactory::box()->simpleBox(ProductComponentView::form($form),_('New product')),
		]);
	}

	public function edit(array $data = null): void
	{
		$typeValue = Support::typeBuilder($data);
		$this->idthing = $typeValue->getIdthing();
		$name = $typeValue->getValue('name');
		$idproduct = $typeValue->getId();

		// NAVBAR
		$this->addHeader(
			ProductComponentView::navbarItem($name, $idproduct, ["object"=>$this->idthing])
		);

		// CONTENT MAIN
		$this->addMain([
			// FORM
			ComponentFactory::box()->simpleBox(
				ProductComponentView::form(
					ComponentFactory::form("form-product",['class'=>'form-basic form-product']),
					'update',$data
				),_('Product')
			),
			// ACTIONS
			ComponentFactory::reactShell('action')->setIdHasPart($this->idthing)->ready(),
			// IMAGES
			ComponentFactory::reactShell('imageObject')->setIdHasPart($this->idthing)->ready()
		]);
	}
}
