<?php
namespace Plinct\Cms\Http\Support;

use Plinct\Cms\Http\View\Component\Box\Box;
use Plinct\Cms\Http\View\Component\ComponentFactory;
use Plinct\Cms\Http\View\Component\Form\Form;
use Plinct\Cms\Http\View\Component\Navbar\Navbar;
use Plinct\Cms\Http\View\Component\ReactShell\ReactShell;
use Plinct\Cms\Http\View\Component\Table\Table;
use Plinct\Tool\DateTime\DateTimeInterface;
use Plinct\Tool\ToolBox;
use Plinct\Tool\TypeBuilder;
use Plinct\Web\Fragment\Icons\IconsFragment;

class SupportHttp
{
	/**
	 * @return Box
	 */
	public static function box(): Box
	{
		return ComponentFactory::box();
	}

	/**
	 * @param string $input
	 * @return string
	 */
	public static function camelCaseToSentence(string $input): string
	{
		return ToolBox::camelCaseToSentence($input);
	}

	/**
	 * @return ComponentFactory
	 */
	public static function getComponents(): ComponentFactory
	{
		return new ComponentFactory();
	}

	/**
	 * @param string|null $datetime
	 * @return DateTimeInterface
	 */
	public static function dateTime(string $datetime = null): DateTimeInterface
	{
		return ToolBox::dateTime($datetime);
	}

	/**
	 * @param string $string
	 * @return false|string
	 */
	public static function decodeCript(string $string): false|string
	{
		return gzinflate(base64_decode($string));
	}

	/**
	 * @param string $string
	 * @return false|string
	 */
	public static function encodeCript(string $string): false|string
	{
		return base64_encode(gzdeflate(urlencode($string)));
	}

	/**
	 * @param string $formName
	 * @param array|null $attributes
	 * @return Form
	 */
	public static function form(string $formName, array $attributes = null): Form
	{
		return ComponentFactory::form($formName, $attributes);
	}

	/**
	 * @return IconsFragment
	 */
	public static function icons(): IconsFragment
	{
		return ComponentFactory::icon();
	}

	/**
	 * @return Navbar
	 */
	public static function navbar(): Navbar
	{
		return ComponentFactory::navbar();
	}

	/**
	 * @param string $type
	 * @param array $attributes
	 * @return ReactShell
	 */
	public static function reactShell(string $type, array $attributes = []): ReactShell
	{
		return ComponentFactory::reactShell($type, $attributes);
	}

	/**
	 * @param array|null $attributes
	 * @return Table
	 */
	public static function table(array $attributes = null): Table
	{
		return ComponentFactory::table($attributes);
	}

	/**
	 * @param array $value
	 * @return TypeBuilder
	 */
	public static function typeBuilder(array $value): TypeBuilder
	{
		return ToolBox::typeBuilder($value);
	}
}
