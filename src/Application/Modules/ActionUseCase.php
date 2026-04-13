<?php
namespace Plinct\Cms\Application\Modules;

use GuzzleHttp\Exception\GuzzleException;
use Plinct\Cms\Infrastructure\Modules\ModuleApiProvider;

readonly class ActionUseCase
{
	public function __construct(private ModuleApiProvider $moduleApi)
	{
	}

	/**
	 * @throws GuzzleException
	 */
	public function withObject(array $queryParams): array
	{
		$object = $queryParams['object'] ?? null;

		// OBJECT
		if ($object) {
			$dataApi = $this->moduleApi->read('thing',['idthing'=>$object, 'hasPart'=>true]);
			if ($dataApi['status'] === false) {
				return $dataApi;
			}
			return ['object' => $dataApi['data'][0] ?? []];
		}
		return ['status'=>true, 'message'=>'No object found', 'data'=>[]];
	}

	/**
	 * @throws GuzzleException
	 */
	public function show(string $id, array $queryParams = []): array
	{
		$params = array_merge(['idaction' => $id, 'properties' => 'object'], $queryParams);
		return $this->moduleApi->read('action', $params);
	}

}
