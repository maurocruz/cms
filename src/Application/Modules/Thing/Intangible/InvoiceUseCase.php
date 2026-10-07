<?php
namespace Plinct\Cms\Application\Modules\Thing\Intangible;

use GuzzleHttp\Exception\GuzzleException;
use Plinct\Cms\Infrastructure\Modules\ModuleApiProvider;

readonly class InvoiceUseCase
{
	public function __construct(
		private ModuleApiProvider $moduleApi
	) { }

	/**
	 * @throws GuzzleException
	 */
	public function index(array $sanitizedParams = []): array
	{
		$provider = $sanitizedParams['provider'] ?? null;
		if($provider) {
			return $this->moduleApi->read('thing',['idthing'=>$provider, 'hasPart'=>true]);
		}
		return $this->moduleApi->read('invoice', $sanitizedParams);
	}
}
