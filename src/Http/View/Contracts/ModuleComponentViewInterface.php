<?php
namespace Plinct\Cms\Http\View\Contracts;

use Plinct\Cms\Domain\Entities\Thing;
use Plinct\Cms\Http\View\Component\Form\Form;
use Plinct\Tool\TypeBuilder;

interface ModuleComponentViewInterface
{
	public static function navbarMaster(string $type, int $level, array $tabs = []): array;

	public static function navbarItem(TypeBuilder $typeBuilder, int $level = 4, array $tabs = []): array;

	public static function navbarParent(string $name, string $id, string $nameParent, string $idparent, array $queryStrings = null ): array;

	public static function form(string $type, string $case = 'create'): Form;

	public static function formThing(Form $form, Thing $thing = null, bool $isChildren = false): Form;
}
