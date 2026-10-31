<?php
namespace Plinct\Cms\Http\View\Modules\Thing\CreativeWork\Certification;

use Plinct\Cms\Domain\Entities\CreativeWork\Certification;
use Plinct\Cms\Http\Support\SupportHttp;
use Plinct\Cms\Http\View\Component\ComponentFactory;
use Plinct\Cms\Http\View\Modules\Thing\CreativeWork\CreativeWorkView;
use Plinct\Cms\Http\View\Template\Template;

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

		$this->addMain(
			SupportHttp::box()->simpleBox(CertificationComponentView::formCertification(), _('New certification'))
		);
	}

	public function edit(array $data = null): void
	{
		$certification = new Certification($data);

		// NAVBAR
		$this->addHeader(
			CertificationComponentView::navbarThing($certification)
		);

		// FORM
		$this->addMain([
			SupportHttp::box()->simpleBox(CertificationComponentView::formCertification('update', $certification), _('Edit certification')),
			// IMAGE OBJECT
			SupportHttp::reactShell('imageObject')->setIdHasPart($certification->idthing)->ready()
		]);
	}
}
