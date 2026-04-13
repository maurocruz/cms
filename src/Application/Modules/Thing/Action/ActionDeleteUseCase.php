<?php
namespace Plinct\Cms\Application\Modules\Thing\Action;

use GuzzleHttp\Exception\GuzzleException;
use Plinct\Cms\Application\Support\SupportApplication;
use Plinct\Cms\Infrastructure\Modules\ModuleApiProvider;

readonly class ActionDeleteUseCase
{
	public function __construct(
		private ModuleApiProvider $moduleApiProvider
	) {	}

	/**
	 * @throws GuzzleException
	 */
	public function delete(array $parseBody): array
	{
		// SANITIZE PARAMS
		$sanitizeParams = SupportApplication::sanitizeParams($parseBody);

		// ISOLAR IDACTION E ID OBJECT
		$idaction = $sanitizeParams['idaction'] ?? null;
		$idthing = $sanitizeParams['idthing'] ?? null;
		$objectId = $sanitizeParams['object'] ?? null;
		if (!$idaction || !$objectId || !$idthing) {
			return ['status'=>false, 'message'=>'idaction and object id are required', 'data'=>['idaction'=>$idaction, 'idthing'=>$idthing, 'idobject'=>$objectId]];
		}
		// OBTER OBJECT
		$dataObject = $this->moduleApiProvider->read('thing', ['idthing'=>$objectId, 'hasPart'=>true]);
		if ($dataObject['status'] === false) {
			return $dataObject;
		}
		$object = $dataObject['data'][0] ?? null;
		if (!$object) {
			return ['status'=>false, 'message'=>'object not found!', 'data'=>['idaction'=>$idaction, 'idobject'=>$objectId]];
		}
		$objectTypeBuilder = SupportApplication::typeBuilder($object);
		$idobject = $objectTypeBuilder->getId();
		$typeObject = $objectTypeBuilder->getType();

		// DELETAR ACTION
		$dataDeletedAction = $this->moduleApiProvider->delete('thing', ['idthing'=>$idthing]);
		if ($dataDeletedAction['status'] === false) {
			return ['status'=>false, 'message'=> $dataDeletedAction['message'], 'data'=>['idaction'=>$idaction, 'idobject'=>$idobject, 'typeObject'=>$typeObject]];
		}
		return ['status'=>true, 'message'=>'action deleted!', 'data'=>['idaction'=>$idaction, 'idobject'=>$idobject, 'typeObject'=>$typeObject]];
	}
}
