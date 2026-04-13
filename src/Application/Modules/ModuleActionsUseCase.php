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
				return $this->moduleApi->delete($type, ["idthing" => $idthing]);
			}
			return ['status' => false, 'message' => 'No id params input', 'data' => []];
		}
		return ['status' => false, 'message' => 'No params input', 'data' => []];
	}
}
