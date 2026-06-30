<?php
namespace Plinct\Cms\Http\View\Modules\Thing;

use Plinct\Cms\Domain\Entities\Thing;
use Plinct\Cms\Http\Support\SupportHttp;
use Plinct\Cms\Http\View\Component\ComponentFactory;
use Plinct\Cms\Http\View\Component\Form\Form;
use Plinct\Cms\Http\View\Component\ReactShell\ReactShell;
use Plinct\Cms\Http\View\Contracts\ModuleComponentViewInterface;
use Plinct\Tool\TypeBuilder;

class ThingComponentView implements ModuleComponentViewInterface
{
	/**
	 * @param string $type
	 * @param array $attributes
	 * @return string
	 */
	public static function listIndex(string $type, array $attributes = []): string
	{
		$reactShell = ComponentFactory::reactShell($type, $attributes);
		return $reactShell->ready();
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
	 * @param string $type
	 * @param int $level
	 * @param array $tabs
	 * @param string|null $querystrings
	 * @return array
	 */
	public static function navbarMaster(string $type, int $level, array $tabs = [], string $querystrings = null): array
	{
		$navbar = SupportHttp::navbar()
			->type($type)
			->title(_($type))
			->level($level)
			->newTab('/admin/'.lcfirst($type).$querystrings, SupportHttp::icons()->home())
			->newTab('/admin/'.lcfirst($type).'/new'.$querystrings, SupportHttp::icons()->plus());
		foreach ($tabs as $link => $text) {
			$navbar->newTab($link, $text);
		}
		return $navbar->search()->ready();
	}

	public static function navbarThing(Thing $thing, int $level = 4, array $tabs = []): array
	{
		$navbar = SupportHttp::navbar()
			->type('thing')
			->title($thing->name)
			->level($level)
			->newTab('/admin/'.lcfirst($thing->type).'/edit/'.$thing->id, SupportHttp::icons()->home());

		if (!empty($tabs)) {
			foreach ($tabs as $key => $value) {
				$navbar->newTab( $key, $value);
			}
		}

		return $navbar->ready();
	}

	/**
	 * @param TypeBuilder $typeBuilder
	 * @param int $level
	 * @param array $tabs
	 * @return array
	 */
	public static function navbarItem(TypeBuilder $typeBuilder, int $level = 4, array $tabs = []): array
	{
		$type = $typeBuilder->getType();
		$name = $typeBuilder->getValue('name');
		$id = $typeBuilder->getId();

		$navbar = SupportHttp::navbar()
			->type($type)
			->title(_($name))
			->level($level)
			->newTab("/admin/" . lcfirst($type) . "/edit/$id", SupportHttp::icons()->home());

		if (!empty($tabs)) {
			foreach ($tabs as $key => $value) {
				$navbar->newTab( $key, $value);
			}
		}

		return	$navbar->ready();
	}

	/**
	 * @param string $name
	 * @param string $id
	 * @param string $nameParent
	 * @param string $idparent
	 * @param array|null $queryStrings
	 * @return array
	 */
	public static function navbarParent(string $name, string $id, string $nameParent, string $idparent, array $queryStrings = null): array
	{
		return [];
	}

	/**
	 * @param string $type
	 * @param string $case
	 * @return Form
	 */
	public static function form(string $type, string $case = 'create'): Form
	{
		$form = ComponentFactory::form("form-$type", ["class"=>"form-basic form-$type"]);
		$form->setIdform("form-$type-$case");
		$form->action("/admin/$type/$case");
		$form->method('post');
		return $form;
	}

	/**
	 * @param Form $form
	 * @param Thing|null $thing
	 * @param bool $isChildren
	 * @param array $excludes
	 * @param bool $richtext
	 * @return Form
	 */
	public static function formThing(Form $form, Thing $thing = null, bool $isChildren = false, array $excludes = [], bool $richtext = false ): Form
	{
		$case = $thing ? 'case' : 'new';
		// Expandig box
		$form->content(ComponentFactory::box()->expandingBoxWithoutContent(_("Thing"), "form-thing", !$isChildren));

		if (!$form->getIdform()) {
			$form->setIdform("form-".($thing->type ?? "type")."-".($thing->idthing ?? 'new'));
		}
		$form->addMandatories(['name']);
		// CONTENT
		$form->content("<div class='form-thing-extract'>");
		$form->content("<p class='form-thing-extract-type'>$thing->type</p>");
		// IDTHING HIDDEN
		if ($thing->idthing) {
			$form->input('idthing', $thing->idthing, 'hidden');
		}
		// name
		$form->fieldsetWithInput('name', $thing->name, $nameOfName ?? _('Name'));
		// alternateName
		if (!in_array('alternateName', $excludes)) {
			$form->fieldsetWithInput('alternateName', $thing->alternateName, _('Alternate name'));
		}
		// disambiguatingDescription
		if (!in_array('disambiguatingDescription', $excludes)) {
			$form->fieldsetWithTextarea('disambiguatingDescription', $thing->disambiguatingDescription, _('Short description for disambiguating'),['class'=>'thing-disambiguatingDescription']);
		}
		// description
		if ($richtext) {
			$form->content(
				ComponentFactory::box()->expandingBox(
					_('Description'),
					"<textarea name='description' class='thing-description' id='description$thing->idthing' style='min-height: 300px;'>$thing->description</textarea>",
					false,
					'width: 100%;'
				)
			);
			$form->setEditor("description$thing->idthing", "editor$case$thing->idthing");
		} else {
			$form->fieldsetWithTextarea('description', $thing->description, _('Description'), attributesTextarea: ['style'=>'min-height: 75px;']);
		}
		// url
		$form->fieldsetWithInput('url', $thing->url, _('url'));
		// image url
		$form->fieldsetWithInput('image',$thing->image, _('Image path'));
		// attachments
		if ($thing->type === 'mediaObject') {
			// date registered
			$form->fieldsetWithInput("dateRegistered", $thing->dateRegistered, _("Date registered"), "datetime-local", null, ["disabled"]);
			// last modified
			$form->fieldsetWithInput("lastModified", $thing->lastModified, _("Last modified"), "datetime-local", null, ["disabled"]);
		} else {
			$accept = match ($thing->type) {
				"audioObject" => "audio/*",
				"imageObject" => "image/*",
				"videoObject" => "video/*",
				default => null
			};
			$form->fieldsetWithInput('uploadfile', null, _('Attachment'), 'file', null, ['accept' => $accept]);
		}
		// end form-thing-extract
		$form->content("</div>");

		// additionalType
		if ($thing->type) {
			$form->content(
				ComponentFactory::reactShell($thing->type)->setProperty('additionalType')->setIdHasPart($thing->idthing)->ready()
			);
		}

		// end expanding box
		$form->content("</div>");

		//
		return $form;
	}
}
