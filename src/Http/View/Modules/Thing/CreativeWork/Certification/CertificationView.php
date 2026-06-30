<?php
namespace Plinct\Cms\Http\View\Modules\Thing\CreativeWork\Certification;

use Plinct\Cms\Http\View\Component\ComponentFactory;
use Plinct\Cms\Http\View\Modules\Thing\CreativeWork\CreativeWorkView;
use Plinct\Cms\Http\View\Template\Template;
use Plinct\Cms\Support\Support;

class CertificationView extends CreativeWorkView
{

	public function __construct(Template $template)
	{
		parent::__construct($template);
		$this->addHeader(CertificationComponentView::navbar());
	}

	public function index(array $data = null, array $queryParams = []): void
	{
		$this->addMain(
		  ComponentFactory::reactShell('certification')->setColumnsTable(['alternateName'=>_('Alternate name'),'certificationIdentification'=>_("Certification identification")])->setDataset('params',http_build_query($queryParams))->ready()
		);
	}

	public function new(array $data = null): void
	{
		$form = ComponentFactory::form("form-certification",['class'=>'form-basic form-certification']);
		$this->addMain(
			ComponentFactory::box()->expandingBox(_('New certification'), CertificationComponentView::form($form), true)
		);
	}

	public function edit(array $data = null): void
	{
		// NAVBAR
		$typeBuilder = Support::typeBuilder($data);
		$this->addHeader(CertificationComponentView::navbarItem($typeBuilder));
		$form = ComponentFactory::form("form-certification",['class'=>'form-basic form-certification']);
		$this->addMain(
			ComponentFactory::box()->expandingBox(_('Edit certification'), CertificationComponentView::form($form, 'edit', $data), true)
		);
	}
}
