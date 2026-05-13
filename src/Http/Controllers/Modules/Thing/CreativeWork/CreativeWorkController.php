<?php
namespace Plinct\Cms\Http\Controllers\Modules\Thing\CreativeWork;

use Plinct\Cms\Application\Modules\ModuleUseCase;
use Plinct\Cms\Http\Controllers\Abstracts\ControllerAbstract;
use Plinct\Cms\Http\View\Modules\Thing\CreativeWork\CreativeWorkView;

class CreativeWorkController extends ControllerAbstract
{
	public function __construct(
		CreativeWorkView $view,
		ModuleUseCase $useCase
	) {
		parent::__construct($useCase, $view);
	}


}
