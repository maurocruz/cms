<?php
namespace Plinct\Cms\Http\View\Modules\Thing\CreativeWork\WebSite;

use Plinct\Cms\Domain\Entities\CreativeWork\WebSite;
use Plinct\Cms\Http\Support\SupportHttp;
use Plinct\Cms\Http\View\Modules\Thing\CreativeWork\CreativeWorkComponentView;

class WebSiteComponentView extends CreativeWorkComponentView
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

	public static function navbarWebSiteItem(WebSite $website, int $level = 4): array
	{
		$id = $website->id;
		$idthing = $website->idthing;
		$query = "?isPartOf=$idthing";
		$name = $website->name;

		return SupportHttp::navbar()
			->type('webSite')
			->title(_($name))
			->level($level)
			->newTab("/admin/webSite/edit/$id", SupportHttp::icons()->home())
			->newTab('/admin/webPage' . $query , _('Web pages'))
			->ready();
	}

	public static function formWebSite(string $case='create', WebSite $webSite = null): array
	{
		$webSite = $webSite ?? new WebSite();

		$form = parent::form('webSite',$case);

		if ($case === 'update') {
			$form->input('idthing', $webSite->idthing,'hidden');
			$form->input('idwebSite',$webSite->id,'hidden');
		}
		// form creativeWork
		$form = parent::formCreativeWork($form, $webSite, true);
		//button
		$form->submitButtonSend();
		if ($case == 'update') {
			$form->submitButtonDelete("/admin/creativeWork/delete");
		}
		//return
		return $form->ready();
	}
}
