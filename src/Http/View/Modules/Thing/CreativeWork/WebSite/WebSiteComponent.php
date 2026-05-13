<?php
namespace Plinct\Cms\Http\View\Modules\Thing\CreativeWork\WebSite;

use Plinct\Cms\Http\Support\SupportHttp;
use Plinct\Cms\Http\View\Component\Form\Form;
use Plinct\Cms\Http\View\Modules\Thing\CreativeWork\CreativeWorkComponentView;
use Plinct\Tool\TypeBuilder;

class WebSiteComponent
{
	public static function navbar(array $querystrings = null): array
	{
		$navbar = SupportHttp::navbar();
		$navbar
			->type('webSite')
			->title("WebSite")
			->level(3)
			->newTab('/admin/webSite', SupportHttp::icons()->home())
			->newTab('/admin/webSite/new', SupportHttp::icons()->plus())
			->search();
		return $navbar->ready();
	}

	public static function navbarItem(TypeBuilder $typeBuilder, int $level = 4): array
	{
		$name = $typeBuilder->getValue('name');
		$id = $typeBuilder->getId();
		$idthing = $typeBuilder->getIdthing();
		$query = "?isPartOf=$idthing";

		return SupportHttp::navbar()
			->type('webSite')
			->title(_($name))
			->level($level)
			->newTab("/admin/webSite/edit/$id", SupportHttp::icons()->home())
			->newTab('/admin/webPage' . $query , _('Web pages'))
			->ready();
	}

	public static function formWebSite(Form $form, string $case='create', array $value = null): array
	{
		$form->action("/admin/webSite/$case")->method('post');
		if ($value) {
			$tbWebSite = SupportHttp::typeBuilder($value);
			$idthing = $tbWebSite->getIdthing();
			$idwebSite = $tbWebSite->getId();
			$form->input('idthing',(string) $idthing,'hidden');
			$form->input('idwebSite',(string) $idwebSite,'hidden');
		}
		// form creativeWork
		$form = CreativeWorkComponentView::formThing($form, $value, true);
		//button
		$form->submitButtonSend();
		if ($case == 'update') {
			$form->submitButtonDelete("/admin/creativeWork/delete");
		}
		//return
		return $form->ready();
	}
}
