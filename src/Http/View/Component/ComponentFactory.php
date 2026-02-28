<?php
namespace Plinct\Cms\Http\View\Component;

use Plinct\Cms\Domain\Config\ConfigDomain;
use Plinct\Cms\Http\View\Component\Box\Box;
use Plinct\Cms\Http\View\Component\Form\Form;
use Plinct\Cms\Http\View\Component\Navbar\Navbar;
use Plinct\Cms\Http\View\Component\ReactShell\ReactShell;
use Plinct\Cms\Http\View\Component\Table\Table;
use Plinct\Web\Fragment\Fragment;
use Plinct\Web\Fragment\Icons\IconsFragment;

class ComponentFactory
{
	/**
	 * @return Box
	 */
	public static function box(): Box
	{
		return new Box();
	}


	public static function icon(): IconsFragment {
		return Fragment::icons();
	}

	// FORM
	public static function form(string $formName, array $attributes = null): Form
	{
		$form = new Form();
		$form->setFormName($formName);
		$form->setAttributes($attributes);
		return $form;
	}

	// NAVBAR
	public static function navbar(string $title = null, array $tabs = null, int $level = 2, array $searchInput = null): Navbar
	{
		return new Navbar($title, $tabs, $level, $searchInput);
	}

	// REACT
	public static function reactShell(string $type, array $attributes = []): ReactShell
	{
		$reactShell = new ReactShell($type, $attributes);
		$reactShell->setApiHost(ConfigDomain::getApiHost());
		return $reactShell;
	}

	/**
	 * @param array|null $attributes
	 * @return Table
	 */
	public static function table(array $attributes = null): Table
	{
		return new Table($attributes);
	}
}
