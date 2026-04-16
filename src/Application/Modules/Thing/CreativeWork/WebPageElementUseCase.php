<?php
namespace Plinct\Cms\Application\Modules\Thing\CreativeWork;

use GuzzleHttp\Exception\GuzzleException;
use Plinct\Cms\Application\Support\SupportApplication;
use Plinct\Cms\Infrastructure\Modules\ModuleApiProvider;

readonly class WebPageElementUseCase
{
	public function __construct(
		private ModuleApiProvider $moduleApi
	) { }

	/**
	 * @throws GuzzleException
	 */
	public function index(array $queryParams = []): array
	{
		// SANITIZE PARAMS
		$sanitizedParams = SupportApplication::sanitizeParams($queryParams);
		// OBTÉM WEB ELEMENTS DO BANCO DE DADOS
		$sanitizedParams['orderBy'] = 'position';
		$dataWebPageElements = $this->moduleApi->read('webPageElement', $sanitizedParams);
		if ($dataWebPageElements['status'] === false) {
			return $dataWebPageElements;
		}
		// OBTÉM WEB PAGE DO BANCO DE DADOS
		$isPartOf = $sanitizedParams['isPartOf'] ?? null;
		$dataWebPages = $this->moduleApi->read('webPage', ['thing' => $isPartOf, 'properties' => 'isPartOf']);
		if ($dataWebPages['status'] === false) {
			return $dataWebPages;
		}
		return ['status' => true, 'message' => 'Web Page Elements found', 'data' => ['webPagesElements'=>$dataWebPageElements['data'],'isPartOf'=>$dataWebPages['data'] ?? []]];
	}

	/**
	 * @throws GuzzleException
	 */
	public function show(string $idwebPageElement, array $queryParams = []): array
	{
		// SANITIZE PARAMS
		$sanitizedParams = SupportApplication::sanitizeParams($queryParams);

		$sanitizedParams['properties'] = 'isPartOf';
		// OBTÉM DADOS DO BANCO DE DADOS
		return $this->moduleApi->read('webPageElement', ['idwebPageElement' => $idwebPageElement] + $sanitizedParams);
	}
}
