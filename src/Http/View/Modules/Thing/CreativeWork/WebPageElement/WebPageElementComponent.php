<?php
namespace Plinct\Cms\Http\View\Modules\Thing\CreativeWork\WebPageElement;

use Plinct\Cms\Domain\Entities\CreativeWork\WebPageElement;
use Plinct\Cms\Http\Support\SupportHttp;
use Plinct\Cms\Http\View\Modules\Thing\CreativeWork\CreativeWorkComponentView;
use Plinct\Cms\Http\View\Modules\Thing\CreativeWork\WebPage\WebPageComponentView;

class WebPageElementComponent extends WebPageComponentView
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

	public static function formWebPageElement(string $case = 'create', WebPageElement $webPageElement = null): array
	{
		$webPageElement = $webPageElement ?? new WebPageElement();
		$form = parent::form('webPageElement', $case);
		if ($case === 'update') {
			$form->input('idwebPageElement', $webPageElement->id,'hidden');
			$form->input('idthing', $webPageElement->idthing,'hidden');
		}
		// creativeWork form
		CreativeWorkComponentView::formCreativeWork($form, $webPageElement, true);
		// SUBMITS
		$form->submitButtonSend();
		if ($case === 'update') {
			$form->submitButtonDelete('/admin/webPageElement/delete');
		}
		return $form->ready();
	}
}
