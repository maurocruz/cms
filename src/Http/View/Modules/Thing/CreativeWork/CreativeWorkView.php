<?php
namespace Plinct\Cms\Http\View\Modules\Thing\CreativeWork;

use Plinct\Cms\Domain\Entities\CreativeWork\CreativeWork;
use Plinct\Cms\Http\View\Component\ComponentFactory;
use Plinct\Cms\Http\View\Modules\Thing\ThingView;
use Plinct\Cms\Http\View\Template\Template;

class CreativeWorkView extends ThingView
{

	public function __construct(Template $template)
	{
		parent::__construct($template);
		//
		$this->addHeader(CreativeWorkComponentView::navbar());
	}

	public function index(array $data = null): void
	{
		// CONTENT MAIN
		$this->addMain(
			ComponentFactory::reactShell('creativeWork')->ready()
		);
	}

	public function new(array $data = null): void
	{
		// CONTENT MAIN
		$this->addMain(
			ComponentFactory::box()->expandingBox(
				_('New creativeWork'),
				CreativeWorkComponentView::formSelf()->ready(),
				true
			)
		);
	}

	public function edit(array $data = null): void
	{
		$creativeWork = new CreativeWork($data);
		$this->addMain(
			ComponentFactory::box()->expandingBox(
				_('Edit creativeWork'),
				CreativeWorkComponentView::formSelf($creativeWork)->ready(),
				true
			)
		);
	}
}
