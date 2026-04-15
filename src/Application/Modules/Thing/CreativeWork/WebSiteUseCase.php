<?php
namespace Plinct\Cms\Application\Modules\Thing\CreativeWork;

use GuzzleHttp\Exception\GuzzleException;
use Plinct\Cms\Application\Support\SupportApplication;
use Plinct\Cms\Infrastructure\Modules\ModuleApiProvider;

readonly class WebSiteUseCase
{
	public function __construct(
		private ModuleApiProvider $moduleApi
	) { }

	/**
	 * @throws GuzzleException
	 */
	public function show(string $idwebSite, array $queryParams = []): array
	{
		$parasm = SupportApplication::sanitizeParams($queryParams);

		return $this->moduleApi->read('webSite', ['idwebSite' => $idwebSite] + $parasm);
	}
}
