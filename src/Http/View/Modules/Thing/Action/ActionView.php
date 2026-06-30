<?php
namespace Plinct\Cms\Http\View\Modules\Thing\Action;

use Plinct\Cms\Domain\Entities\Action\Action;
use Plinct\Cms\Http\Support\SupportHttp;
use Plinct\Cms\Http\View\Component\ComponentFactory;
use Plinct\Cms\Http\View\Modules\Thing\Product\ProductComponentView;
use Plinct\Cms\Http\View\Modules\Thing\ThingView;
use Plinct\Cms\Support\Support;

class ActionView extends ThingView
{
	public function index(array $data = null): void
	{
		// OBJECT
		$objectData = $data['object'] ?? null;
		$idthingObject = null;
		if ($objectData) {
			$object = SupportHttp::typeBuilder($objectData);
			$type = $object->getType();
			$name = $object->getValue('name');
			$idobject = $object->getId();
			$idthingObject = $object->getIdthing();
			if ($type == 'Product') {
				$this->addHeader(
					ProductComponentView::navbarProductItem($name, $idobject, ['object'=>$idthingObject])
				);
			}
		}
		// NAVBAR ACTION
		$this->addHeader(
			ActionComponentView::navbar(['object'=>$idthingObject])
		);

		// CONTENT
		$reactComponent = ComponentFactory::reactShell('action');
		if ($objectData) {
			$reactComponent->setIdIsPartOf($idthingObject);
		}
		$this->addMain(
			$reactComponent->ready()
		);
	}

	/**
	 * @param array|null $data
	 * @return void
	 */
	public function new(array $data = null): void
	{
		// NAVBAR OBJECT
		$object = $data['object'] ?? null;
		$idthingObject = null;
		if ($object) {
			$ObjectBilder = Support::typeBuilder($object);
			$idthingObject = $ObjectBilder->getIdthing();
			$this->addHeader(ActionComponentView::navbarObject($object));
		}
		// NAVBAR ACTION
		$this->addHeader(
			ActionComponentView::navbar(['object'=>$idthingObject])
		);
		// FORM
		$this->addMain(
			ComponentFactory::box()->simpleBox(ActionComponentView::formAction(), _('New action'))
		);
	}

	public function edit(array $data = null): void
	{
		$action = new Action($data);
		$idobject = null;
		if ($action->object) {
			$objectBuilder = Support::typeBuilder($action->object);
			$idobject = $objectBuilder->getIdthing();
			$this->addHeader(ActionComponentView::navbarObject($action->object));
		}
		// NAVBAR
		if($idobject) {
			$this->addHeader(
				ActionComponentView::navbarActionItem($action->name, $action->id, ['object' => $idobject])
			);
		}

		// CONTENT
		$this->addMain([
			ComponentFactory::box()->expandingBox(_('Edit action'), ActionComponentView::formAction('update', $action), true),
			ComponentFactory::reactShell('imageObject')->setIdHasPart($action->idthing)->ready()
		]);
	}
}
