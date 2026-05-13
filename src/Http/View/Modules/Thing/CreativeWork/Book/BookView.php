<?php
namespace Plinct\Cms\Http\View\Modules\Thing\CreativeWork\Book;

use Plinct\Cms\Http\View\Component\ComponentFactory;
use Plinct\Cms\Http\View\Modules\Thing\CreativeWork\CreativeWorkView;
use Plinct\Cms\Http\View\Modules\Thing\ThingComponentView;
use Plinct\Cms\Support\Support;

class BookView extends CreativeWorkView
{

	public function index(array $data = null): void
	{
		// NAVBAR
		$this->addHeader(
			ThingComponentView::navbarMaster('Book', 2)
		);

		$this->addMain(
			ComponentFactory::reactShell('book')->ready()
		);
	}

	public function new(array $data = null): void
	{
		$this->addHeader(
			ThingComponentView::navbarMaster('Book', 2)
		);

		$this->addMain(
			ComponentFactory::box()->simpleBox(
				BookComponentView::formBook(),
				_('Add new')
			)
		);
	}

	public function edit(array $data = null): void
	{
		$typeBuilder = Support::typeBuilder($data);

		// NAVBAR MASTER
		$this->addHeader([
			BookComponentView::navbarMaster('Book', 2),
			BookComponentView::navbarItem($typeBuilder),
		]);

		// FORM BOOK
		$this->addMain([
			ComponentFactory::box()->expandingBox(
				_('Edit'),
				BookComponentView::formBook('update', $data),
				true
			),
			ComponentFactory::reactShell('imageObject')->setIdHasPart($typeBuilder->getIdthing())->ready(),
		]);
	}
}
