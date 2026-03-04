<?php
namespace Plinct\Cms\Application\Modules;

use GuzzleHttp\Exception\GuzzleException;
use Plinct\Cms\Infrastructure\Modules\ModuleApiProvider;

readonly class ModuleActionsUseCase
{
	public function __construct(private ModuleApiProvider $moduleApi)
	{
	}

	/**
	 * @throws GuzzleException
	 */
	public function delete(string $type, array $params = null): array
	{
		if ($params) {
			$idthing = $params["idthing"] ?? $params['thing'] ?? null;
			if ($idthing) {
				$dataApi = $this->moduleApi->delete($type, ["idthing" => $idthing]);
				if (isset($dataApi['status']) && $dataApi['status'] === 'success') {
					return ['status'=>true, 'message'=>"Module $type deleted successfully", 'data'=>[]];
				} else {
					if (isset($dataApi['data'][0]) && is_string($dataApi['data'][0])) {
						$dataApi['message'] = $dataApi['message']." ".$dataApi['data'][0];
					}
					return ['status'=>false, 'message'=>$dataApi['message']];
				}
			}
			return ['status'=>false, 'message'=>'No id params input', 'data'=>[]];
		}
		return ['status'=>false, 'message'=>'No params input', 'data'=>[]];
	}

}
