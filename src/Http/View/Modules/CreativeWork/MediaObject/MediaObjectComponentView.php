<?php

namespace Plinct\Cms\Http\View\Modules\CreativeWork\MediaObject;

use Plinct\Cms\Http\Support\SupportHttp;
use Plinct\Cms\Http\View\Component\ComponentFactory;
use Plinct\Cms\Http\View\Component\Form\Form;
use Plinct\Cms\Http\View\Contracts\ModuleComponentViewInterface;
use Plinct\Cms\Http\View\Modules\CreativeWork\CreativeWorkComponentView;

class MediaObjectComponentView implements ModuleComponentViewInterface
{
	public static function navbar(array $querystrings = null): array
	{
		return ComponentFactory::navbar()
			->type('mediaObject')
			->title(_('Media object'))
			->level(3)
			->newTab('/admin/mediaObject', ComponentFactory::icon()->home())
			->newTab('/admin/mediaObject/new', ComponentFactory::icon()->plus())
			->ready();
	}

	public static function navbarItem(string $name, string $id, array $querystrings = null): array
	{
		return ComponentFactory::navbar()->ready();
	}

	public static function navbarParent(string $name, string $id, string $nameParent, string $idparent, array $queryStrings = null): array
	{
		return ComponentFactory::navbar()->ready();
	}

	public static function form(Form $form, string $case = 'create', array $value = null): array
	{
		$form->action("/admin/mediaObject/$case")->method('post');
		if ($value) {
			$encodingFormat = $value['encodingFormat'] ?? null;
			$contentUrl = $value['contentUrl'] ?? null;
			if ($encodingFormat == 'application/pdf') {
				$form->content("<iframe src='$contentUrl' width='60%' height='600px' style='margin: 0 20%'></iframe>");
			}
			$tbMediaObject = SupportHttp::typeBuilder($value);
			$idmediaObject = $tbMediaObject->getId();
			$idthing = $tbMediaObject->getIdthing();
			$form->input('idthing',(string) $idthing,'hidden');
			$form->input('idmediaObject',(string) $idmediaObject,'hidden');
		}
		// form
		self::formFragment($form, $value);
		// submit
		$form->submitButtonSend();
		if ($value) {
			$form->submitButtonDelete('/admin/mediaObject/delete');
		}
		return $form->ready();
	}

	public static function formFragment(Form $form, array $value = null, bool $isChildren = false): Form
	{
		// CREATIVE WORK FORM
		$form = CreativeWorkComponentView::formFragment($form, $value, !!$value);
		if ($value) {
			$type = $value['@type'] ?? null;
			if ($type !== 'MediaObject') {
				$form->content(
					ComponentFactory::box()->expandingBoxWithoutContent(_("Media object") . " " . _('properties'), "form-mediaObject")
				);
			}
			// mediaObject properties
			$bitrate = $value['bitrate'] ?? null;
			$duration = $value['duration'] ?? null;
			$contentSize = $value['contentSize'] ?? null;
			$contentUrl = $value['contentUrl'] ?? null;
			$encodingFormat = $value['encodingFormat'] ?? null;
			$height = $value['height'] ?? null;
			$width = $value['width'] ?? null;
			$uploadDate = $value['uploadDate'] ?? null;
			// contentUrl
			$form->fieldsetWithInput('contentUrl', $contentUrl, _('Content url'), 'url', null, ['disabled']);
			// encoding format
			$form->fieldsetWithInput('encodingFormat', $encodingFormat, _('Encoding format'), 'text', null, ['disabled']);
			// width
			$form->fieldsetWithInput('width', $width, _('Width'), 'number', null, ['step' => '1','disabled']);
			// height
			$form->fieldsetWithInput('height', $height, _('Height'), 'number', null, ['step' => '1','disabled']);
			// duration
			$form->fieldsetWithInput('duration', $duration, _('Duration'), 'time');
			// contentSize
			$form->fieldsetWithInput('contentSize', $contentSize, _('Content size'), 'number', null, ['disabled']);
			// bitrate
			$form->fieldsetWithInput('bitrate', $bitrate, _('Bitrate'), 'number', null, ['disabled']);
			// uploadDate
			$form->fieldsetWithInput('uploadDate', $uploadDate, _('Upload date'), 'datetime-local', null, ['disabled']);
			if ($type !== 'MediaObject') {
				$form->content("</div>");
			}
		}
		return $form;
	}
}
