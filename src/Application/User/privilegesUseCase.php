<?php
namespace Plinct\Cms\Application\User;

use GuzzleHttp\Exception\GuzzleException;
use Plinct\Cms\Application\Support\SupportApplication;
use Plinct\Cms\Infrastructure\Http\ApiClient;

readonly class privilegesUseCase
{
	public function __construct(private ApiClient $apiClient)
	{}

	/**
	 * @throws GuzzleException
	 */
	public function create(array $parseBody): array
	{
		// SANITIZE PARAMS
		$parseBody = SupportApplication::sanitizeParams($parseBody);
		$parseBody['action'] = implode('',$parseBody['action']);
		$parseBody['namespace'] = implode(',',$parseBody['namespace']);
		// SALVAR PRIVILEGES
		$dataApi = $this->apiClient->post('user/privileges', $parseBody);
		if ($dataApi['status'] === false) {
			return $dataApi;
		}
		$userPrivileges = $dataApi['data'][0];
		$iduser_privileges = $userPrivileges['iduser_privileges'];
		$iduser = $userPrivileges['iduser'];
		return ['status'=>true, 'message' => 'user_privileges was created!', 'data'=>['iduser'=>$iduser, 'iduser_privileges'=>$iduser_privileges]];
	}

	/**
	 * @throws GuzzleException
	 */
	public function delete(array $params = []): array
	{
		// SANITIZE PARAMS
		$params = SupportApplication::sanitizeParams($params);
		$iduser_privileges = $params['iduser_privileges'] ?? null;
		$iduser = $params['iduser'] ?? null;
		if (!$iduser_privileges) {
			return ['status'=>false, 'message'=>'iduser_privileges is required'];
		}
		// OBTÉM PRIVILEGES
		$dataRead = $this->apiClient->get("user/privileges", ['iduser_privileges' => $iduser_privileges]);
		if ($dataRead['status'] === false) {
			return $dataRead;
		}
		$dataPrivileges = $dataRead['data'][0] ?? null;
		if (!$dataPrivileges) {
			return ['status'=>false, 'message'=>'user_privileges not found!', 'data'=>['iduser'=>$iduser, 'iduser_privileges'=>$iduser_privileges]];
		}
		$iduser = $dataPrivileges['iduser'];
		// APAGAR PRIVILEGES
		$dataDelete = $this->apiClient->delete("user/privileges", ['iduser_privileges' => $iduser_privileges]);

		if($dataDelete['status'] === false) {
			return ['status'=>false, 'message'=>'user_privileges was not deleted!', 'data'=>['iduser'=>$iduser, 'iduser_privileges'=>$iduser_privileges]];
		} else {
			return ['status'=>true, 'message' => 'user_privileges was deleted!', 'data'=>['iduser'=>$iduser, 'iduser_privileges'=>$iduser_privileges]];
		}
	}

	/**
	 * @throws GuzzleException
	 */
	public function update(array $parseBody):array
	{
		// SANITIZE PARAMS
		$parseBody = SupportApplication::sanitizeParams($parseBody);
		$iduser = $parseBody['iduser'] ?? null;
		$iduser_privileges = $parseBody['iduser_privileges'] ?? null;
		$action = $parseBody['action'] ?? null;
		$namespace = $parseBody['namespace'] ?? null;
		if (!$iduser_privileges || !$iduser) {
			return ['status'=>false, 'message'=>'iduser_privileges or iduser is required'];
		}
		if ($action) {
			$parseBody['action'] = implode('',$action);
		}
		if ($namespace) {
			$parseBody['namespace'] = implode(',',$namespace);
		}
		// UPDATE PRIVILEGES
		$data = $this->apiClient->put("user/privileges", $parseBody);
		if ($data['status'] === true) {
			return ['status'=>true, 'message' => 'user_privileges was updated!', 'data'=>['iduser'=>$iduser, 'iduser_privileges'=>$iduser_privileges]];
		} else {
			return ['status'=>false, 'message' => 'user_privileges was not updated!', 'data'=>['iduser'=>$iduser, 'iduser_privileges'=>$iduser_privileges]];
		}
	}
}
