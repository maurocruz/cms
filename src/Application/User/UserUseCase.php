<?php
namespace Plinct\Cms\Application\User;

use GuzzleHttp\Exception\GuzzleException;
use Plinct\Cms\Application\Abstracts\UseCaseAbstract;
use Plinct\Cms\Application\Support\SupportApplication;
use Plinct\Cms\Infrastructure\Http\ApiClient;

class UserUseCase extends UseCaseAbstract
{

	public function __construct(
		private readonly ApiClient $apiClient
	) { }

	/**
	 * @throws GuzzleException
	 */
	public function list(array $params = []): array
	{
		return $this->apiClient->get('user',$params);
	}

	/**
	 * @throws GuzzleException
	 */
	public function show(string $id): array
	{
		return $this->apiClient->get('user',['iduser'=>$id, 'properties'=>'privileges,userCreator']);
	}

	/**
	 * @throws GuzzleException
	 */
	public function delete(array $params)
	{
		// SANITIZE PARAMS
		$params = SupportApplication::sanitizeParams($params);
		$iduser = $params['iduser'] ?? null;
		if (!$iduser) {
			return ['status'=>false, 'message'=>'iduser is required'];
		}
		return $this->apiClient->delete('user', ['iduser'=>$iduser]);
	}
}
