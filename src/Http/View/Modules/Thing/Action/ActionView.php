<?php
namespace Plinct\Cms\Http\View\Modules\Thing\Action;

use Plinct\Cms\Http\Support\SupportHttp;
use Plinct\Cms\Http\View\Component\ComponentFactory;
use Plinct\Cms\Http\View\Modules\Product\ProductComponentView;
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
					ProductComponentView::navbarItem($name, $idobject, ['object'=>$idthingObject])
				);
			}
		}
		// NAVBAR ACTION
		$this->addHeader(ActionComponentView::navbar(['object'=>$idthingObject]));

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
		$form = ComponentFactory::form('form-action', ['class'=>'form-basic form-action']);
		$this->addMain(
			ComponentFactory::box()->simpleBox(ActionComponentView::form($form, 'create', $data), _('New action'))
		);
	}

	public function edit(array $data = null): void
	{
		$typeValue = Support::typeBuilder($data);
		$idthing = $typeValue->getIdthing();
		$this->setIdthing($idthing);
		$this->setType($typeValue->getType());
		$name = $typeValue->getValue('name');
		$idaction = $typeValue->getId();
		$object = $data['object'][0] ?? null;
		$idobject = null;
		if ($object) {
			$objectBuilder = Support::typeBuilder($object);
			$idobject = $objectBuilder->getIdthing();
			$this->addHeader(ActionComponentView::navbarObject($object));
		}
		// NAVBAR
		$this->addHeader(ActionComponentView::navbarItem($name, $idaction, ['object' => $idobject]));

		// CONTENT
		$form = ComponentFactory::form('form-action', ['class'=>'form-basic form-action']);
		$this->addMain([
			ComponentFactory::box()->expandingBox(_('Edit action'), ActionComponentView::form($form, 'update', $data), true),
			ComponentFactory::reactShell('imageObject')->setIdHasPart($idthing)->ready()
		]);
	}
}
