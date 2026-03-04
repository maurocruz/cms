<?php
namespace Plinct\Cms\Http\View\Modules\CreativeWork\MediaObject;

use Plinct\Cms\Http\View\Component\ComponentFactory;
use Plinct\Cms\Http\View\Modules\CreativeWork\CreativeWorkComponentView;
use Plinct\Cms\Http\View\Modules\CreativeWork\CreativeWorkView;
use Plinct\Cms\Http\View\Template\Template;

class MediaObjectView extends CreativeWorkView
{
	public function __construct(Template $template)
	{
		parent::__construct($template);
		$this->addHeader(MediaObjectComponentView::navbar());
	}

	public function index(array $data = null): void
	{
		$this->addMain(
		  ComponentFactory::reactShell('mediaObject')->ready()
		);
	}

	public function new(array $data = null): void
	{
		$form = ComponentFactory::form("form-mediaObject",['class'=>'form-basic form-creativeWork form-mediaObject']);
		$this->addMain(
			ComponentFactory::box()->simpleBox(MediaObjectComponentView::form($form),_('New mediaObject'))
		);
	}

	public function edit(array $data = null): void
	{
		$isPartOf = $data['isPartOf'] ?? null;

		$form = ComponentFactory::form("form-mediaObject",['class'=>'form-basic form-creativeWork form-mediaObject']);
		$this->addMain(
			ComponentFactory::box()->simpleBox(MediaObjectComponentView::form($form,'update',$data),_('Edit mediaObject')),
		);
		// IS PART OF
		if ($isPartOf) {
			$this->addMain(
				CreativeWorkComponentView::tableIsPartOf($isPartOf)
			);
		}
	}
}
