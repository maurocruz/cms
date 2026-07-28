<?php
namespace Plinct\Cms\Http\View\Modules\Thing\CreativeWork\MediaObject;

use Plinct\Cms\Domain\Entities\CreativeWork\MediaObject\MediaObject;
use Plinct\Cms\Http\View\Component\ComponentFactory;
use Plinct\Cms\Http\View\Component\Form\Form;
use Plinct\Cms\Http\View\Modules\Thing\CreativeWork\CreativeWorkComponentView;

class MediaObjectComponentView extends CreativeWorkComponentView
{
	public static function navbarMediaObject(): array
	{
		return ComponentFactory::navbar()
			->type('mediaObject')
			->title(_('Media object'))
			->level(3)
			->newTab('/admin/mediaObject', ComponentFactory::icon()->home())
			->newTab('/admin/audioObject', _('Audios'))
			->newTab('/admin/imageObject', _('Images'))
			->newTab('/admin/videoObject', _('Videos'))
			->ready();
	}

	public static function navbarParent(string $name, string $id, string $nameParent, string $idparent, array $queryStrings = null): array
	{
		return ComponentFactory::navbar()->ready();
	}

	public static function formMediaObject(MediaObject $mediaObject = null): array
	{
		$mediaObject = $mediaObject ?? new MediaObject();
		$form = parent::form('mediaObject', $mediaObject->id ? 'update' : 'create');
		if ($mediaObject->id) {
			$encodingFormat = $mediaObject->encodingFormat;
			$contentUrl = $mediaObject->contentUrl;
			if ($encodingFormat == 'application/pdf') {
				$form->content("<iframe src='$contentUrl' width='60%' height='600px' style='margin: 0 20%'></iframe>");
			}
			$form->input('idthing', $mediaObject->idthing,'hidden');
			$form->input('idmediaObject', $mediaObject->id,'hidden');
		}
		// form
		self::formMediaObjectFragment($form, $mediaObject, true);
		// submit
		$form->submitButtonSend();
		if ($mediaObject->id) {
			$form->submitButtonDelete('/admin/mediaObject/delete');
		}
		return $form->ready();
	}

	public static function formMediaObjectFragment(Form $form, MediaObject $mediaObject = null, bool $isChildren = false, array $excludes = [], bool $richtext = false): Form
	{
		// CREATIVE WORK FORM
		$form = parent::formCreativeWork($form, $mediaObject, $isChildren, $excludes, $richtext);

		if ($mediaObject->id) {
			if ($mediaObject->type !== 'MediaObject') {
				$form->content(
					ComponentFactory::box()->expandingBoxWithoutContent(_("Media object"), "form-mediaObject")
				);
			}

			// contentUrl
			$form->fieldsetWithInput('contentUrl', $mediaObject->contentUrl, _('Content url'), 'url', null, ['disabled']);
			// encoding format
			$form->fieldsetWithInput('encodingFormat', $mediaObject->encodingFormat, _('Encoding format'), 'text', null, ['disabled']);
			// width
			$form->fieldsetWithInput('width', $mediaObject->width, _('Width'), 'number', null, ['step' => '1','disabled']);
			// height
			$form->fieldsetWithInput('height', $mediaObject->height, _('Height'), 'number', null, ['step' => '1','disabled']);
			// duration
			$form->fieldsetWithInput('duration', $mediaObject->duration, _('Duration'), 'time');
			// contentSize
			$form->fieldsetWithInput('contentSize', $mediaObject->contentSize, _('Content size'), 'number', null, ['disabled']);
			// bitrate
			$form->fieldsetWithInput('bitrate', $mediaObject->bitrate, _('Bitrate'), 'number', null, ['disabled']);
			// uploadDate
			$form->fieldsetWithInput('uploadDate', $mediaObject->uploadDate, _('Upload date'), 'datetime-local', null, ['disabled']);
			if ($mediaObject->type !== 'MediaObject') {
				$form->content("</div>");
			}
		}
		return $form;
	}
}
