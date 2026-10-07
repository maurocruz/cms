<?php
namespace Plinct\Cms\Application\Modules\Thing\Intangible;

use GuzzleHttp\Exception\GuzzleException;
use Plinct\Cms\Application\Support\SupportApplication;
use Plinct\Cms\Infrastructure\Modules\ModuleApiProvider;

readonly class OrderUseCase
{
	public function __construct(
		private ModuleApiProvider $moduleApi
	)	{ }

	/**
	 * @throws GuzzleException
	 */
	public function index(array $queryParams = []): array
	{
		//SANITIZE PARAMS
		$sanitizedParams = SupportApplication::sanitizeParams($queryParams);

		// BUSCAR SELLER
		$seller = $sanitizedParams['seller'] ?? null;
		if($seller) {
			$dataSeller = $this->moduleApi->read('thing',['idthing'=>$seller, 'hasPart'=>true]);
			if ($dataSeller['status'] === false) {
				return $dataSeller;
			}
			$sellerData = $dataSeller['data'][0] ?? null;

			if (!$sellerData) {
				return ['status'=>false, 'message'=>'seller not found!', 'data'=>['seller'=>$seller]];
			}
			 return ['status'=>true, 'message'=>'seller found!', 'data'=>['seller'=>$sellerData]];
		}
		return ['status' => false, 'message'=>'No object found', 'data'=>[]];
	}

	/**
	 * @throws GuzzleException
	 */
	public function show(string $id, array $queryParams = []): array
	{
		return $this->moduleApi->read('order', ['idorder'=>$id, 'properties'=>'seller,customer']);
	}

	/**
	 * @throws GuzzleException
	 */
	public function new(array $queryParams): false|array
	{
		$seller = $queryParams['seller'] ?? null;
		if ($seller) {
			return $this->moduleApi->read('thing',['idthing'=>$seller, 'hasPart'=>true]);
		}
		return false;


	}
}
