<?php
namespace Plinct\Cms\Http\View\Modules\Thing\CreativeWork;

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
		$form = ComponentFactory::form("form-creativeWork", ['class'=>'form-basic form-creativeWork']);
		$this->addMain(
			ComponentFactory::box()->expandingBox(
				_('New creativeWork'),
				CreativeWorkComponentView::formSelf($form)->ready(),
				true
			)
		);
	}

	public function edit(array $data = null): void
	{
		$form = ComponentFactory::form("form-creativeWork", ['class'=>'form-basic form-creativeWork']);
		$this->addMain(
			ComponentFactory::box()->expandingBox(
				_('Edit creativeWork'),
				CreativeWorkComponentView::formSelf($form, 'update', $data)->ready(),
				true
			)
		);
	}
}
