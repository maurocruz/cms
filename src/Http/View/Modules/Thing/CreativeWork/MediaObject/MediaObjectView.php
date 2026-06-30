<?php
namespace Plinct\Cms\Http\View\Modules\Thing\CreativeWork\MediaObject;

use Plinct\Cms\Domain\Entities\CreativeWork\MediaObject\MediaObject;
use Plinct\Cms\Http\View\Component\ComponentFactory;
use Plinct\Cms\Http\View\Modules\Thing\CreativeWork\CreativeWorkComponentView;
use Plinct\Cms\Http\View\Modules\Thing\CreativeWork\CreativeWorkView;
use Plinct\Cms\Http\View\Template\Template;

class MediaObjectView extends CreativeWorkView
{
	public function __construct(Template $template)
	{
		parent::__construct($template);
		$this->addHeader(MediaObjectComponentView::navbarMediaObject());
	}

	public function index(array $data = null): void
	{
		$this->addMain(
		  ComponentFactory::reactShell('mediaObject')->ready()
		);
	}

	public function new(array $data = null): void
	{
		$this->addMain(
			ComponentFactory::box()->simpleBox(
				MediaObjectComponentView::formMediaObject(),_('New mediaObject')
			)
		);
	}

	public function edit(array $data = null): void
	{
		$mediaObject = new MediaObject($data);
		// NAV BAR ITEM
		$this->addHeader(
			MediaObjectComponentView::navbarThing($mediaObject)
		);

		// FORM MEDIA OBJECT
		$this->addMain(
			ComponentFactory::box()->simpleBox(MediaObjectComponentView::formMediaObject($mediaObject),_('Edit mediaObject')),
		);

		// IS PART OF
		$isPartOf = $data['isPartOf'] ?? null;
		if ($isPartOf) {
			$this->addMain(
				CreativeWorkComponentView::tableIsPartOf($isPartOf)
			);
		}
	}
}
