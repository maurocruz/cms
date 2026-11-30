<?php
namespace Plinct\Cms\Http\Controllers\Modules;

use Plinct\Cms\Application\Modules\ModuleUseCase;
use Plinct\Cms\Http\Controllers\Abstracts\ControllerAbstract;
use Plinct\Cms\Http\View\Modules\Thing\Product\ProductView;

class ProductController extends ControllerAbstract
{
	public function __construct(
		ModuleUseCase $moduleUseCase,
		ProductView $view
	)	{
		parent::__construct($moduleUseCase, $view);
	}
}
