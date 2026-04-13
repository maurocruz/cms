<?php
namespace Plinct\Cms\Application\Modules;

use GuzzleHttp\Exception\GuzzleException;
use Plinct\Cms\Infrastructure\Modules\ModuleApiProvider;
use Plinct\Cms\Support\Support;

readonly class ModuleCreateUseCase
{
	public function __construct(
		private ModuleApiProvider $moduleApi
	) { }

	/**
	 * @throws GuzzleException
	 */
	public function create(string $type, array $data, array $filesUpload = null): array
	{
		$dataApi = $this->moduleApi->create($type, $data, $filesUpload);

		// SE HOUVER EXCEPTION NA RESPOSTA
		if (is_int($dataApi['status'])) {
			return  ['status' => false, 'message' => 'Error: '. $dataApi['reasonPhrase'], 'data' => $dataApi];
		}

		if ($dataApi['status'] === true) {
			$value = $dataApi['data'][0];
			if (isset($value["@id"])) {
				$typeBuilder = Support::typeBuilder($value);
				$type = $typeBuilder->getType();
				$idType = $typeBuilder->getId();
			} else {
				$type = $value['type'];
				$idType = $value['id'.lcfirst($type)];
			}
			$dataReturn = ['type'=>$type, 'id'.lcfirst($type) => $idType];
			return ['status'=>true, 'message'=>'Module created successfully', 'data'=>$dataReturn];
		}

		return ['status'=>false, 'message'=>'Error: '. $dataApi['message'], 'data'=>$dataApi['message']];

	}
}
