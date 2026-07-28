<?php
namespace Plinct\Cms\Http\View\Modules\Thing\CreativeWork\Collection;

use Plinct\Cms\Domain\Entities\CreativeWork\Collection;
use Plinct\Cms\Http\View\Modules\Thing\CreativeWork\CreativeWorkComponentView;

class CollectionComponentView extends CreativeWorkComponentView
{
	public static function formCollection(string $case = 'create', Collection $collection = null, string $idcreativeWork = null): array
	{
		$collection = $collection ?? new Collection();

		$form = parent::form('collection', $case);

		if ($case === 'update') {
			$form->input('idcollection', $collection->id,'hidden');
		}
		// CREATIVE WORK FORM
		$form = CreativeWorkComponentView::formCreativeWork($form, $collection, $case === 'update');
		// SUBMIT
		$form->submitButtonSend();
		if ($case === 'update') {
			$form->submitButtonDelete('/admin/collection/delete');
		}
		return $form->ready();
	}
}
