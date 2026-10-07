<?php
namespace Plinct\Cms\Application\Modules\Thing\Event;

use Exception;
use GuzzleHttp\Exception\GuzzleException;
use Plinct\Cms\Application\Support\SupportApplication;
use Plinct\Cms\Http\ExceptionHandlers\ApiException;
use Plinct\Cms\Infrastructure\Modules\ModuleApiProvider;
use Plinct\Cms\Support\Support;

readonly class EventUseCase
{
	public function __construct(
		private ModuleApiProvider $moduleApiProvider
	) { }

	/**
	 * @throws GuzzleException
	 * @throws Exception
	 */
	public function create(array $params, array $filesUpload = null): array
	{
		if (isset($params['startTime'])) {
			$params['startDate'] = $params['startDate'] . " ". $params['startTime'];
			unset($params['startTime']);
		}
		if (isset($params['endTime'])) {
			$params['endDate'] = $params['endDate'] . " ". $params['endTime'];
			unset($params['endTime']);
		}
		$dataApi = $this->moduleApiProvider->create('event', $params, $filesUpload);

		// SE HOUVER EXCEPTION NA RESPOSTA
		if (is_int($dataApi['status'])) {
			throw new Exception('Error: '. $dataApi['reasonPhrase'], $dataApi['status']);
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

		throw new ApiException($dataApi);
	}

	/**
	 * @throws GuzzleException
	*/
	public function update(array $params): array
	{
		if (isset($params['startTime'])) {
			$params['startDate'] = $params['startDate'] . " ". $params['startTime'];
			unset($params['startTime']);
		}
		if (isset($params['endTime'])) {
			$params['endDate'] = $params['endDate'] . " ". $params['endTime'];
			unset($params['endTime']);
		}
		$params = SupportApplication::sanitizeParams($params);
		$dataApi = $this->moduleApiProvider->update('event', $params);
		return SupportApplication::returnsActions('update', $dataApi);
	}
}
