<?php
namespace Plinct\Cms\Http\Controllers\Modules\Thing\Organization;

use Plinct\Cms\Application\Modules\ModuleUseCase;
use Plinct\Cms\Http\Controllers\Abstracts\ControllerAbstract;
use Plinct\Cms\Http\View\Modules\Thing\Organization\LocalBusinessView;

class LocalBusinessController extends ControllerAbstract
{
	public function __construct(
		LocalBusinessView $view,
		ModuleUseCase $moduleUseCase
	) {
		parent::__construct($moduleUseCase, $view);
	}
}
