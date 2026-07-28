<?php
namespace Plinct\Cms\Http\View\Modules\Thing\CreativeWork\MediaObject;

use Plinct\Cms\Domain\Entities\CreativeWork\MediaObject\VideoObject;
use Plinct\Cms\Http\View\Component\ComponentFactory;
use Plinct\Cms\Http\View\Template\Template;

class VideoObjectView extends MediaObjectView
{
	public function __construct(Template $template)
	{
		parent::__construct($template);
		$this->addHeader(
			VideoObjectComponentView::navbarVideoObject()
		);
	}

	public function index(array $data = null, array $queryParams = null): void
	{
		$this->addMain(
			ComponentFactory::reactShell('videoObject')->ready()
		);
	}

	public function edit(array $data = null): void
	{
		$videoObject = new VideoObject($data);
		// NAV BAR ITEM
		$this->addHeader(
			VideoObjectComponentView::navbarThing($videoObject)
		);

		$this->addMain(
			ComponentFactory::box()->simpleBox([
				// FORM VIDEO
				VideoObjectComponentView::formVideoObject($videoObject),
				// IS PART OF
				ComponentFactory::reactShell('videoObject')->setIdIsPartOf($videoObject->idthing)->setProperty('isPartOf')->ready(),
			],
				_('Edit imageObject')
			)
		);
	}
}
