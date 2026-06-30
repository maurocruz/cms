<?php
namespace Plinct\Cms\Http\View\Modules\Thing\CreativeWork\MediaObject;

use Plinct\Cms\Domain\Entities\CreativeWork\MediaObject\VideoObject;
use Plinct\Cms\Http\View\Component\ComponentFactory;

class VideoObjectComponentView extends MediaObjectComponentView
{

	public static function navbarVideoObject(): array
	{
		return ComponentFactory::navbar()
			->type('videoObject')
			->title(_('Video object'))
			->level(3)
			->newTab('/admin/videoObject', ComponentFactory::icon()->home())
			->ready();
	}

	public static function formVideoObject(VideoObject $videoObject = null): array
	{
		$videoObject = $videoObject ?? new VideoObject();
		$form = parent::form('imageObject', $videoObject->id ? 'update' : 'create');

		if ($videoObject->id) {
			$form->input('idimageObject', $videoObject->id, 'hidden');
			$form->content("<video class='form-imageObject-image' controls><source src='$videoObject->contentUrl'/></video>");
		}

		$form = parent::formMO($form, $videoObject, true);

		// submit
		$form->submitButtonSend();
		if ($videoObject->id) {
			$form->submitButtonDelete('/admin/mediaObject/delete');
		}

		return $form->ready();
	}
}
