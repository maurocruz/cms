<?php
namespace Plinct\Cms\Http\Controllers\Modules\Thing\CreativeWork;

use Plinct\Cms\Application\Modules\ModuleUseCase;
use Plinct\Cms\Http\Controllers\Abstracts\ControllerAbstract;
use Plinct\Cms\Http\View\Modules\Thing\CreativeWork\Certification\CertificationView;

class CertificationController extends ControllerAbstract
{
	public function __construct(
		CertificationView $view,
		ModuleUseCase $moduleUseCase
	)	{
		parent::__construct($moduleUseCase, $view);
	}
}
