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
			// THING
			$idthing = $params["idthing"] ?? $params['thing'] ?? null;
			if ($idthing) {
				return $this->moduleApi->delete($type, ["idthing" => $idthing]);
			}
			// ORDER
			if ($type === 'order' && isset($params['idorder'])) {
				return $this->moduleApi->delete('order', ["idorder" => $params['idorder']]);
			}

			return ['status' => false, 'message' => 'No id params input', 'data' => []];
		}
		return ['status' => false, 'message' => 'No params input', 'data' => []];
	}
}
