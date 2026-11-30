<?php
namespace Plinct\Cms\Http\Controllers\Auth;

use GuzzleHttp\Exception\GuzzleException;
use Plinct\Cms\Application\Authentication\LoginUser;
use Plinct\Cms\Http\Support\SupportHttp;
use Psr\Http\Message\ResponseInterface;
use Psr\Http\Message\ServerRequestInterface;

readonly class LoginAuthehticationController
{
	public function __construct(private LoginUser $loginUser)
	{
	}

	/**
	 * @throws GuzzleException
	 */
	public function __invoke(ServerRequestInterface $request, ResponseInterface $response): ResponseInterface
	{
		$params = $request->getParsedBody();
		unset($params['submit']);
		$loginResponse = $this->loginUser->login($params['email'], $params['password']);
		// IF FAIL
		if (isset($loginResponse['status']) && $loginResponse['status'] === false)	{
			return $response->withHeader("Location", "/admin/auth/login?wrnc=" . SupportHttp::encodeCript($loginResponse['message']))->withStatus(302);
		} elseif (isset($loginResponse['status']) && $loginResponse['status'] === true) {
			return $response->withHeader("Location", $_SERVER['HTTP_REFERER'] ?? "/admin")->withStatus(302);
		} else {
			return $response->withHeader("Location", "/admin/auth/login?wrnc=" . SupportHttp::encodeCript("Login failed"))->withStatus(302);
		}
	}

}
