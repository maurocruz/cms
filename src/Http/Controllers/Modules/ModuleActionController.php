<?php
namespace Plinct\Cms\Http\Controllers\Modules;

use GuzzleHttp\Exception\GuzzleException;
use Plinct\Cms\Application\Modules\ModuleActionsUseCase;
use Plinct\Cms\Http\Support\SupportHttp;
use Psr\Http\Message\ResponseInterface;
use Psr\Http\Message\ServerRequestInterface;

readonly class ModuleActionController
{
	public function __construct(
		private ModuleActionsUseCase $moduleActionsUseCase
	) { }

	/**
	 * @throws GuzzleException
	 */
	public function delete(ServerRequestInterface $request, ResponseInterface $response): ResponseInterface
	{
		$type = $request->getAttributes()['type'];
		$params = $request->getParsedBody();
		$id = $params["id$type"] ?? "";
		$seller = $params["seller"] ?? "";
		$dataUseCase = $this->moduleActionsUseCase->delete($type, $params);
		if ($dataUseCase['status'] === true) {
			$location = "/admin/$type?seller=$seller&ntcc=" . SupportHttp::encodeCript($dataUseCase['message']);
		} else {
			$location = "/admin/".$type."/edit/$id?wrnc=" . SupportHttp::encodeCript($dataUseCase['message']);
		}
		return $response->withHeader('Location', $location)->withStatus(302);
	}
}
