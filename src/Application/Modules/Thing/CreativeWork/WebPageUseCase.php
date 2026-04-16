<?php
namespace Plinct\Cms\Application\Modules\Thing\CreativeWork;

use GuzzleHttp\Exception\GuzzleException;
use Plinct\Cms\Application\Support\SupportApplication;
use Plinct\Cms\Infrastructure\Modules\ModuleApiProvider;

readonly class WebPageUseCase
{
	public function __construct(
		private ModuleApiProvider $moduleApi
	)	{	}

	/**
	 * @throws GuzzleException
	 */
	public function index(array $queryParams = []): array
	{
		$isPartOf = $queryParams['isPartOf'] ?? null;
		if ($isPartOf) {
			return $this->moduleApi->read('WebSite', ['thing'=>$isPartOf]);
		}
		return ['status'=>true, 'message'=>'No object found', 'data'=>[]];
	}

	/**
	 * @throws GuzzleException
	 */
	public function show(string $idwebpage, array $params = []): array
	{
		// SANITIZE PARAMS
		$params = SupportApplication::sanitizeParams($params);

		return $this->moduleApi->read('webPage',['idwebPage' => $idwebpage, 'properties'=>'isPartOf'] + $params);
	}

	/**
	 * @throws GuzzleException
	 */
	public function create(array $queryParams): array
	{
		$params = SupportApplication::sanitizeParams($queryParams);
		$isPartOf = $params['isPartOf'] ?? null;
		if ($isPartOf) {
			return $this->moduleApi->read('WebSite', ['thing'=>$isPartOf]);
		}
		return ['status'=>true, 'message'=>'No object found', 'data'=>[]];
	}
}
