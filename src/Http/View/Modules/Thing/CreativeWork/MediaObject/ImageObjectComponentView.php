<?php
namespace Plinct\Cms\Http\View\Modules\Thing\CreativeWork\MediaObject;

use Plinct\Cms\Domain\Entities\CreativeWork\MediaObject\ImageObject;
use Plinct\Cms\Http\View\Component\ComponentFactory;

class ImageObjectComponentView extends MediaObjectComponentView
{
	public static function navbarImageObject(): array
	{
		return ComponentFactory::navbar()
			->type('imageObject')
				->title(_('Image object'))
				->level(3)
				->newTab('/admin/imageObject', ComponentFactory::icon()->home())
				->ready();
	}

	public static function formVideoObject(ImageObject $imageObject = null): array
	{
		$imageObject = $imageObject ?? new ImageObject();
		$form = parent::form('imageObject', $imageObject->id ? 'update' : 'create');

		if ($imageObject->id) {
			$form->input('idimageObject', $imageObject->id, 'hidden');
			$form->content("<figure class='form-imageObject-image'><img src='$imageObject->contentUrl' alt='$imageObject->name'></figure>");
		}

		$form = parent::formMediaObjectFragment($form, $imageObject, true);

		// submit
		$form->submitButtonSend();
		if ($imageObject->id) {
			$form->submitButtonDelete('/admin/mediaObject/delete');
		}

		return $form->ready();
	}
}
