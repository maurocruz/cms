<?php
namespace Plinct\Cms\Http\Controllers\Modules\Thing\CreativeWork;

use Plinct\Cms\Application\Modules\ModuleUseCase;
use Plinct\Cms\Http\Controllers\Abstracts\ControllerAbstract;
use Plinct\Cms\Http\View\Modules\Thing\CreativeWork\Article\ArticleView;

class ArticleController extends ControllerAbstract
{
	public function __construct(
		ArticleView $view,
		ModuleUseCase $moduleUseCase
	)	{
		parent::__construct($moduleUseCase, $view);
	}
}
