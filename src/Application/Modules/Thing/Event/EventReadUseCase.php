<?php
namespace Plinct\Cms\Application\Modules\Thing\Event;

use Exception;
use GuzzleHttp\Exception\GuzzleException;
use Plinct\Cms\Application\Support\SupportApplication;
use Plinct\Cms\Infrastructure\Modules\ModuleApiProvider;

readonly class EventReadUseCase
{
	public function __construct(
		private ModuleApiProvider $moduleApiProvider
	) {	}

	/**
	 * @throws Exception
	 * @throws GuzzleException
	 */
	public function show(string $idevent, array $queryParams = []): array
	{
		// CHECK ID
		if (!is_numeric($idevent)) {
			throw new Exception('ID must be numeric');
		}

		// SANITIZE PARAMS
		$sanitizedParams = SupportApplication::sanitizeParams($queryParams);

		// BUSCA ITEM NA API
		return $this->moduleApiProvider->read('event', ['idevent' => $idevent] + $sanitizedParams);
	}
}
