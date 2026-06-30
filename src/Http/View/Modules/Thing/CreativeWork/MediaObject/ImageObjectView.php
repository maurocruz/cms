<?php
namespace Plinct\Cms\Http\View\Modules\Thing\CreativeWork\MediaObject;

use Plinct\Cms\Domain\Entities\CreativeWork\MediaObject\ImageObject;
use Plinct\Cms\Http\View\Component\ComponentFactory;
use Plinct\Cms\Http\View\Template\Template;

class ImageObjectView extends MediaObjectView
{

	public function __construct(Template $template)
	{
		parent::__construct($template);

		$this->addHeader(ImageObjectComponentView::navbarImageObject());
	}

	public function index(array $data = null): void
	{
		$this->addMain(
			ComponentFactory::reactShell('imageObject')->ready()
		);
	}

	public function edit(array $data = null): void
	{
		$imageObject = new ImageObject($data);
		// NAV BAR ITEM
		$this->addHeader(
			ImageObjectComponentView::navbarThing($imageObject)
		);

		$this->addMain(
			ComponentFactory::box()->simpleBox([
					ImageObjectComponentView::formImageObject($imageObject),
					ComponentFactory::reactShell('imageObject')->setIdIsPartOf($imageObject->idthing)->setProperty('isPartOf')->ready(),
				],
				_('Edit imageObject')
			)
		);
	}
}
