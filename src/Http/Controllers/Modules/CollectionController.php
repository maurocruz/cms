<?php
namespace Plinct\Cms\Http\Controllers\Modules;

use Plinct\Cms\Application\Modules\ModuleUseCase;
use Plinct\Cms\Http\Controllers\Abstracts\ControllerAbstract;
use Plinct\Cms\Http\View\Modules\CreativeWork\Collection\CollectionView;

class CollectionController extends ControllerAbstract
{
	public function __construct(ModuleUseCase $moduleUseCase, CollectionView $view)
	{
		parent::__construct($moduleUseCase, $view);
	}
}
