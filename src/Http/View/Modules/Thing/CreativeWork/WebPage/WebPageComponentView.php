<?php
namespace Plinct\Cms\Http\View\Modules\Thing\CreativeWork\WebPage;

use Plinct\Cms\Http\Support\SupportHttp;
use Plinct\Cms\Http\View\Modules\Thing\CreativeWork\CreativeWorkComponentView;

class WebPageComponentView extends CreativeWorkComponentView
{
	public static function navbarMasterWebPage(array $querystrings = null, int $level = 5): array
	{
		$query = $querystrings ? "?" . http_build_query($querystrings) : null;
		return SupportHttp::navbar()
			->type('webPage')
			->title(_('Web page'))
			->level($level)
			->newTab('/admin/webPage' . $query, SupportHttp::icons()->home())
			->newTab('/admin/webPage/new' . $query, SupportHttp::icons()->plus())
			->search()
			->ready();
	}

	public static function formWebPage(string $method = 'create', array $value = null): array
	{
		$form = parent::form('webPage', $method);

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
		$form = CreativeWorkComponentView::formCreativeWork($form, $value, true);

		// SUBMITS
		$form->submitButtonSend();
		if ($value && $method == 'update') {
			$form->submitButtonDelete('/admin/webPage/delete');
		}

		return $form->ready();
	}
}
