<?php
namespace Plinct\Cms\Http\View\Modules\Thing\Action;

use Plinct\Cms\Domain\Entities\Action\Action;
use Plinct\Cms\Http\Support\SupportHttp;
use Plinct\Cms\Http\View\Component\ComponentFactory;
use Plinct\Cms\Http\View\Component\Navbar\Navbar;
use Plinct\Cms\Http\View\Modules\Thing\Product\ProductComponentView;
use Plinct\Cms\Http\View\Modules\Thing\ThingComponentView;

class ActionComponentView extends ThingComponentView
{
	public static function navbarObject(array $objectData): array
	{
		$object = SupportHttp::typeBuilder($objectData);
		$type = $object->getType();
		$name = $object->getValue('name');
		$idobject = $object->getId();
		$idthingObject = $object->getIdthing();
		if ($type == 'Product') {
			return ProductComponentView::navbarProductItem($name, $idobject, ['object'=>$idthingObject]);
		}
		return [];
	}

	public static function navbar(array $querystrings = null):array
	{
		$string = http_build_query($querystrings);
		$navbar = new Navbar();
		$navbar->title(_('Action'));
		$navbar->newTab("/admin/action". ($string ? "?".$string : ''), ComponentFactory::icon()->home());
		$navbar->newTab("/admin/action/new". ($string ? "?".$string : ''), ComponentFactory::icon()->plus());
		return $navbar->ready();
	}

	public static function navbarActionItem(string $name, string $id, array $querystrings = null): array
	{
		$navbar = new Navbar();
		$navbar->title(_($name));
		$navbar->level(3);
		$navbar->newTab("/admin/action/edit/$id", ComponentFactory::icon()->home());
		return [
			self::navbar($querystrings),
			$navbar->ready()
		];
	}

	public static function navbarParent(string $name, string $id, string $nameParent, string $idparent, array $queryStrings = null): array
	{
		$navbar = new Navbar();
		return $navbar->ready();
	}

	/**
	 * @param string $case
	 * @param Action|null $action
	 * @return array
	 */
	public static function formAction(string $case = 'create', Action $action = null): array
	{
		$action = $action ?? new Action();

		$form = parent::form('action', $case);
		$form->addMandatories(['agent','object']);
		if ($case == 'update') {
			$form->input('idaction', (string) $action->id, 'hidden');
		}
		// THING
		$form = parent::formThing($form, $action);
		// OBJECT
		$form->relationshipOneToOne('thing', _('Object'), 'object', (int) $action->object);
		// ACTION PROCESS
		$form->fieldsetWithInput('actionProcess', $action->actionProcess, _('Process'));
		// ACTION STATUS
		$form->fieldsetWithSelect('actionStatus', $action->actionStatus, [
			'ActiveActionStatus' => _('Active'),
			'CompletedActionStatus' => _('Completed'),
			'FailedActionStatus' => _('Failed'),
			'PotentialActionStatus' => _('Potential'),
			'SuspendedActionStatus' => _('Suspended'),
			'CancelActionStatus' => _('Canceled'),
			'DeleteActionStatus' => _('Deleted'),
		], _('Status'));
		// AGENT
		$form->relationshipOneToOne('person,organization',_('Agent'),'agent', $action->agent);
		// PROVIDER
		$form->relationshipOneToOne('organization,person',_('Provider'),'provider', $action->provider);
		// RESULT
		$form->fieldsetWithTextarea('result', $action->result, _('Result'), attributesTextarea: ['style'=>'min-height: 80px;']);
		// TARGET COLLECTION
		$form->fieldsetWithInput('targetCollection', $action->targetCollection, _('Collection'));
		// START TIME
		var_dump($action->startTime);
		$form->fieldsetWithInput('startTime', $action->startTime, _("Start time"), 'datetime-local');
		// END TIME
		$form->fieldsetWithInput('endTime', $action->endTime, _("End time"), 'datetime-local');
		// SUBMIT
		if ($case == 'update') {
			$form->submitButtonDelete('/admin/action/delete');
		}
		$form->submitButtonSend();
		// READY
		return $form->ready();
	}
}
