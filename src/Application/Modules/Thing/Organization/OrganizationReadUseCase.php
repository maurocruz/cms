<?php
namespace Plinct\Cms\Application\Modules\Thing\Organization;

use Exception;
use GuzzleHttp\Exception\GuzzleException;
use Plinct\Cms\Application\Modules\ModuleUseCase;
use Plinct\Cms\Application\Support\SupportApplication;
use ReflectionException;

readonly class OrganizationReadUseCase extends ModuleUseCase
{
	/**
	 * @throws ReflectionException
	 * @throws Exception
	 * @throws GuzzleException
	 */
	public function show(?string $idorganization, array $queryParams = []): array
	{
		// CHECK ID
		if (!is_numeric($idorganization)) {
			throw new Exception('ID must be numeric');
		}
		// SANITIZE PARAMS
		$sanitizedParams = SupportApplication::sanitizeParams($queryParams);

		// OBTEM ITEM NO BANCO DE DADOS
		return $this->find('organization',['idorganization'=>$idorganization] + $sanitizedParams);
	}
}
