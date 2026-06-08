<?php
namespace Plinct\Cms\Http\Controllers\Modules\Thing\Place;

use Plinct\Cms\Application\Modules\ModuleUseCase;
use Plinct\Cms\Http\Controllers\Abstracts\ControllerAbstract;
use Plinct\Cms\Http\View\Modules\Thing\Place\PlaceView;

class PlaceController extends ControllerAbstract
{
	public function __construct(
		ModuleUseCase $moduleUseCase,
		PlaceView $placeView,
	) {
		parent::__construct($moduleUseCase, $placeView);
	}
}
