<?php

namespace Plinct\Cms\Http\View\Modules\CreativeWork\Collection;

use Plinct\Cms\Http\Support\SupportHttp;
use Plinct\Cms\Http\View\Component\ComponentFactory;
use Plinct\Cms\Http\View\Component\Form\Form;
use Plinct\Cms\Http\View\Contracts\ModuleComponentViewInterface;
use Plinct\Cms\Http\View\Modules\CreativeWork\CreativeWorkComponentView;

class CollectionComponentView implements ModuleComponentViewInterface
{

	public static function navbar(array $querystrings = null): array
	{
		return ComponentFactory::navbar()
			->type('collection')
				->title(_('Collection'))
				->level(3)
				->newTab('/admin/collection', ComponentFactory::icon()->home())
				->newTab('/admin/collection/new', ComponentFactory::icon()->plus())
				->search()
				->ready();
	}

	public static function navbarItem(string $name, string $id, array $querystrings = null): array
	{
		return ComponentFactory::navbar()
			->title(_($name))
				->level(4)
				->newTab("/admin/collection/edit/$id", ComponentFactory::icon()->home())
				->ready();
	}

	public static function navbarParent(string $name, string $id, string $nameParent, string $idparent, array $queryStrings = null): array
	{
		return ComponentFactory::navbar()
			->title(_($name))
				->level(3)
				->newTab("/admin/collection/edit/$id", ComponentFactory::icon()->home())
				->ready();
	}

	public static function form(Form $form, string $case = 'new', array $value = null): array
	{
		$form->action("/admin/collection/$case")->method('post');
		if ($value) {
			$tbCollection = SupportHttp::typeBuilder($value);
			$idcollection = $tbCollection->getId();
			$form->input('idcollection',(string) $idcollection,'hidden');
		}
		// CREATIVE WORK FORM
		$form = CreativeWorkComponentView::formFragment($form, $value, true);
		// SUBMIT
		$form->submitButtonSend();
		if ($value) {
			$form->submitButtonDelete('/admin/collection/erase');
		}
		return $form->ready();
	}

	public static function formFragment(Form $form, array $value = null, bool $isChildren = false): Form
	{
		return $form;
	}
}
