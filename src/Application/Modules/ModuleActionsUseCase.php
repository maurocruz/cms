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
			$id = $params["id$type"] ?? null;
			if ($id) {
				$dataApi = $this->moduleApi->delete($type, ["id$type" => $id]);
				if (isset($dataApi['status']) && $dataApi['status'] === 'success') {
					return ['status'=>true, 'message'=>"Module $type deleted successfully", 'data'=>[]];
				} else {
					return ['status'=>false, 'message'=>$dataApi['message']];
				}
			}
			return ['status'=>false, 'message'=>'No id params input', 'data'=>[]];
		}
		return ['status'=>false, 'message'=>'No params input', 'data'=>[]];
	}

}
