<?php
namespace Plinct\Cms\Http\View\Modules\CreativeWork\WebPage;

use Plinct\Cms\Http\Support\SupportHttp;
use Plinct\Cms\Http\View\Component\Form\Form;
use Plinct\Cms\Http\View\Modules\CreativeWork\CreativeWorkComponentView;
use Plinct\Tool\TypeBuilder;

class WebPageComponent
{
	public static function navbar(array $querystrings = null, int $level = 5): array
	{
		$query = $querystrings ? "?" . http_build_query($querystrings) : null;
		return SupportHttp::navbar()
			->type('webPage')
			->title(_('Web page'))
			->level($level)
			->newTab('/admin/webPage' . $query, SupportHttp::icons()->home())
			->newTab('/admin/webPage/new' . $query, SupportHttp::icons()->plus())
			->ready();
	}

	public static function navbarItem(TypeBuilder $typeBuilder, int $level = 6): array
	{
		$name = $typeBuilder->getValue('name');
		$type = $typeBuilder->getType();
		$idparent = $typeBuilder->getId();
		$parentThing = $typeBuilder->getIdthing();

		return SupportHttp::navbar()
			->type('webPage')
			->title($name)
			->level($level)
			->newTab("/admin/".lcfirst($type)."/edit/".$idparent, SupportHttp::icons()->home())
			->newTab("/admin/webPageElement?isPartOf=$parentThing", _("Web page elements"))
			->ready();
	}

	public static function formWebPage(Form $form, string $method = 'create', array $value = null): array
	{
		$form->action("/admin/webPage/$method")->method('post');

		// IF CREATE
		if ($value && $method == 'create') {
			$tbWebSite = SupportHttp::typeBuilder($value);
			$type = $tbWebSite->getValue('type');
			$idthing = $tbWebSite->getIdthing();
			$form->input('idIsPartOf',(string) $idthing,'hidden');
			$form->input('typeIsPartOf', $type, 'hidden');
			$value = null;
		}

		// IF UPDATE
		if ($value && $method == 'update') {
			$tbWebPage = SupportHttp::typeBuilder($value);
			$idwebPage = $tbWebPage->getId();
			$idthing = $tbWebPage->getIdthing();
			$form->input('idwebPage',(string) $idwebPage,'hidden');
			$form->input('idthing',(string) $idthing,'hidden');
		}
		// CREATIVE WORK FORM
		$form = CreativeWorkComponentView::formFragment($form, $value, true);

		// SUBMITS
		$form->submitButtonSend();
		if ($value && $method == 'update') {
			$form->submitButtonDelete('/admin/webPage/delete');
		}

		return $form->ready();
	}
}
