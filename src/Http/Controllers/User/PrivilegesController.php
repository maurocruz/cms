<?php
namespace Plinct\Cms\Http\Controllers\User;

use GuzzleHttp\Exception\GuzzleException;
use Plinct\Cms\Application\User\privilegesUseCase;
use Plinct\Cms\Http\Support\SupportHttp;
use Psr\Http\Message\ResponseInterface;
use Psr\Http\Message\ServerRequestInterface;

readonly class PrivilegesController
{
	public function __construct(private privilegesUseCase $privilegesUseCase)
	{}

	/**
	 * @throws GuzzleException
	 */
	public function create(ServerRequestInterface $request, ResponseInterface $response): ResponseInterface
	{
		$parseBody = $request->getParsedBody();
		$iduser = $parseBody['iduser'] ?? null;
		if (!$iduser) {
			$location = "/admin/user?wrnc=". SupportHttp::encodeCript(urlencode('Missing iduser'));
		} else {
			$dataUseCase = $this->privilegesUseCase->create($parseBody);
			$location = "/admin/user/edit/$iduser";
			if ($dataUseCase['status'] === true) {
				$location .= "?ntcc=" . SupportHttp::encodeCript(urlencode($dataUseCase['message']));
			} else {
				$location .= "?wrnc=" . SupportHttp::encodeCript(urlencode($dataUseCase['message']));
			}
		}
		return $response->withHeader('Location', $location)->withStatus(302);
	}

	/**
	 * @throws GuzzleException
	 */
	public function delete(ServerRequestInterface $request, ResponseInterface $response): ResponseInterface
	{
		$parseBody = $request->getParsedBody();
		$dataUseCase = $this->privilegesUseCase->delete($parseBody);
		$location = "/admin/user/edit/".$dataUseCase['data']['iduser'];
		if ($dataUseCase['status'] === true) {
			$location .= "?ntcc=".SupportHttp::encodeCript(urlencode($dataUseCase['message']));
		} else {
			$location .= "?wrnc=".SupportHttp::encodeCript(urlencode($dataUseCase['message']));
		}
		return $response->withHeader('Location', $location)->withStatus(302);
	}

	/**
	 * @throws GuzzleException
	 */
	public function update(ServerRequestInterface $request, ResponseInterface $response): ResponseInterface
	{
		$parseBody = $request->getParsedBody();
		$dataUseCase = $this->privilegesUseCase->update($parseBody);
		$location = "/admin/user/edit/".$dataUseCase['data']['iduser'];
		if ($dataUseCase['status'] === true) {
			$location .= "?ntcc=".SupportHttp::encodeCript(urlencode($dataUseCase['message']));
		} else {
			$location .= "?wrnc=".SupportHttp::encodeCript(urlencode($dataUseCase['message']));
		}
		return $response->withHeader('Location', $location)->withStatus(302);
	}
}
