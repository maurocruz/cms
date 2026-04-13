<?php
namespace Plinct\Cms\Http\View\Modules\Thing;

use Plinct\Cms\Http\View\Component\ComponentFactory;
use Plinct\Cms\Http\View\Component\Form\Form;
use Plinct\Cms\Http\View\Contracts\ModuleComponentViewInterface;
use Plinct\Cms\Support\Support;

class ThingComponentView implements ModuleComponentViewInterface
{
	public static function navbar(array $querystrings = null): array
	{
		return [];
	}

	public static function navbarItem(string $name, string $id, array $querystrings = null): array
	{
		return [];
	}

	public static function navbarParent(string $name, string $id, string $nameParent, string $idparent, array $queryStrings = null): array
	{
		return [];
	}

	public static function form(Form $form, string $case = 'new', array $value = null): array
	{
		return $form->ready();
	}

	public static function formFragment(Form $form, array $value = null, bool $isChildren = false, array $excludes = [], bool $richtext = false ): Form
	{
		$case = 'new';
		$idthing = null;
		$type = $value['@type'] ?? null;
		$name = $value['name'] ?? null;
		$alternateName = $value['alternateName'] ?? null;
		$description = $value['description'] ?? null;
		$disambiguatingDescription = $value['disambiguatingDescription'] ?? null;
		$url = $value['url'] ?? null;
		$image = $value['image'] ?? null;
		if ($value) {
			$typeBuilder = Support::typeBuilder($value);
			$idthing = $typeBuilder->getPropertyValue('idthing') ?? null;
			$dateRegistered = $typeBuilder->getPropertyValue('dateRegistered') ?? null;
			$lastModified = $typeBuilder->getPropertyValue('lastModified') ?? null;
			$case = 'edit';
		}
		// Expandig box
		$form->content(ComponentFactory::box()->expandingBoxWithoutContent(_("Thing"), "form-thing", true));

		if (!$form->getIdform()) {
			$form->setIdform("form-".($type ?? "type")."-".($idthing ?? 'new'));
		}
		$form->addMandatories(['name']);
		// CONTENT
		$form->content("<div class='form-thing-extract'>");
		$form->content("<p class='form-thing-extract-type'>$type</p>");
		// IDTHING HIDDEN
		if ($idthing) {
			$form->input('idthing', $idthing, 'hidden');
		}
		// name
		$form->fieldsetWithInput('name', $name, $nameOfName ?? _('Name'));
		// alternateName
		if (!in_array('alternateName', $excludes)) {
			$form->fieldsetWithInput('alternateName', $alternateName, _('Alternate name'));
		}
		// disambiguatingDescription
		if (!in_array('disambiguatingDescription', $excludes)) {
			$form->fieldsetWithTextarea('disambiguatingDescription', $disambiguatingDescription, _('Short description for disambiguating'),['class'=>'thing-disambiguatingDescription']);
		}
		// description
		if ($richtext) {
			$form->content(
				ComponentFactory::box()->expandingBox(
					_('Description'),
					"<textarea name='description' class='thing-description' id='description$idthing' style='min-height: 300px;'>$description</textarea>",
					false,
					'width: 100%;'
				)
			);
			$form->setEditor("description$idthing", "editor$case$idthing");
		} else {
			$form->fieldsetWithTextarea('description', $description, _('Description'), attributesTextarea: ['style'=>'min-height: 75px;']);
		}
		// url
		$form->fieldsetWithInput('url', $url, _('url'));
		// image url
		$form->fieldsetWithInput('image',$image, _('Image path'));
		// additionalType
		if ($type) {
			$form->content(
				ComponentFactory::reactShell($type)->setProperty('addtionalType')->setIdHasPart($idthing)->ready()
			);
		}
		// attachments
		if ($value) {
			// date registered
			$form->fieldsetWithInput("dateRegistered", $dateRegistered, _("Date registered"), "datetime-local", null, ["disabled"]);
			// last modified
			$form->fieldsetWithInput("lastModified", $lastModified, _("Last modified"), "datetime-local", null, ["disabled"]);
		} else {
			$accept = match ($type) {
				"audioObject" => "audio/*",
				"imageObject" => "image/*",
				"videoObject" => "video/*",
				default => null
			};
			$form->fieldsetWithInput('uploadfile', null, _('Attachment'), 'file', null, ['accept' => $accept]);
		}
		// end form-thing-extract
		$form->content("</div>");

		// end expanding box
		$form->content("</div>");
		//
		return $form;
	}
}
