<?php
namespace Plinct\Cms\Http\View\Modules\Thing\CreativeWork\WebPageElement;

use Plinct\Cms\Http\Support\SupportHttp;
use Plinct\Cms\Http\View\Component\Form\Form;
use Plinct\Cms\Http\View\Modules\Thing\CreativeWork\CreativeWorkComponentView;
use Plinct\Tool\TypeBuilder;

class WebPageElementComponent
{
	public static function navbar(array $querystrings = null): array
	{
		return SupportHttp::navbar()
			->type('webPageElement')
			->title(_('Web page element'))
			->level(3)
			->newTab('/admin/webPageElement', SupportHttp::icons()->home())
			->newTab('/admin/webPageElement/new', SupportHttp::icons()->plus())
			->ready();
	}

	public static function navbarItem(TypeBuilder $typeBuilder): array
	{
		$name = $typeBuilder->getValue('name');
		$id = $typeBuilder->getId();
		return SupportHttp::navbar()
			->title(_($name))
			->level(4)
			->newTab("/admin/webPageElement/edit/$id", SupportHttp::icons()->home())
			->ready();
	}

	public static function formWebPageElement(Form $form, string $case = 'create', array $value = null): array
	{
		$form->action("/admin/webPageElement/$case")->method('post');
		if ($value) {
			$tbWebPageElement = SupportHttp::typeBuilder($value);
			$idwebPageElement = $tbWebPageElement->getId();
			$form->input('idwebPageElement',(string) $idwebPageElement,'hidden');
			$idthing = $tbWebPageElement->getIdthing();
			$form->input('idthing',(string) $idthing,'hidden');
		}
		// creativeWork form
		CreativeWorkComponentView::formCreativeWork($form, $value, true);
		// SUBMITS
		$form->submitButtonSend();
		if ($value) {
			$form->submitButtonDelete('/admin/webPageElement/delete');
		}

		return $form->ready();
	}
}
