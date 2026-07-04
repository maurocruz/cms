<?php
namespace Plinct\Cms\Http\View\Modules\Thing\CreativeWork\WebPage;

use Plinct\Cms\Domain\Entities\CreativeWork\CreativeWork;
use Plinct\Cms\Domain\Entities\CreativeWork\WebPage;
use Plinct\Cms\Http\Support\SupportHttp;
use Plinct\Cms\Http\View\Modules\Thing\CreativeWork\CreativeWorkComponentView;

class WebPageComponentView extends CreativeWorkComponentView
{
	public static function navbarMasterWebPage(array $querystrings = null, int $level = 4): array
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

	public static function formWebPage(string $method = 'create', CreativeWork $creativeWork = null): array
	{
		$creativeWork = $creativeWork ?? new WebPage();

		$form = parent::form('webPage', $method);

		// IF CREATE
		if ($method == 'create') {
			$form->input('idIsPartOf', $creativeWork->idthing,'hidden');
			$form->input('typeIsPartOf', $creativeWork->type, 'hidden');
		}

		// IF UPDATE
		if ($method == 'update') {
			$form->input('idwebPage', $creativeWork->id,'hidden');
			$form->input('idthing', $creativeWork->idthing,'hidden');
		}
		// CREATIVE WORK FORM
		$form = parent::formCreativeWork($form, $creativeWork, true);

		// SUBMITS
		$form->submitButtonSend();
		if ($method == 'update') {
			$form->submitButtonDelete('/admin/webPage/delete');
		}

		return $form->ready();
	}
}
