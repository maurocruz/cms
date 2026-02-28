<?php
namespace Plinct\Cms\Http\View\Modules\CreativeWork\Certification;

use Plinct\Cms\Http\View\Component\ComponentFactory;
use Plinct\Cms\Http\View\Modules\CreativeWork\CreativeWorkView;
use Plinct\Cms\Http\View\Template\Template;

class CertificationView extends CreativeWorkView
{

	public function __construct(ComponentFactory $componentFactory, Template $template)
	{
		parent::__construct($componentFactory, $template);
		$this->addHeader(CertificationComponentView::navbar());
	}

	public function index(array $data = null, array $queryParams = []): void
	{
		$this->addMain(
			$this->reactShell('certification')->setColumnsTable(['alternateName'=>_('Alternate name'),'certificationIdentification'=>_("Certification identification")])->setDataset('params',http_build_query($queryParams))->ready()
		);
	}

	public function new(array $data = null): void
	{
		$form = $this->form("form-certification",['class'=>'form-basic form-certification']);
		$this->addMain(
			$this->box()->expandingBox(_('New certification'), CertificationComponentView::form($form), true)
		);
	}

	public function edit(array $data = null): void
	{
		// NAVBAR
		$this->addHeader(CertificationComponentView::navbarItem($data));
		$form = $this->form("form-certification",['class'=>'form-basic form-certification']);
		$this->addMain(
			$this->box()->expandingBox(_('Edit certification'), CertificationComponentView::form($form, 'edit', $data), true)
		);
	}
}
