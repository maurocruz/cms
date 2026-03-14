<?php
namespace Plinct\Cms\Http\Controllers\User;

use GuzzleHttp\Exception\GuzzleException;
use Plinct\Cms\Application\Context\RequestContext;
use Plinct\Cms\Application\User\UserUseCase;
use Plinct\Cms\Http\Support\SupportHttp;
use Plinct\Cms\Http\View\User\UserlistView;
use Plinct\Cms\Http\View\User\UserShowView;
use Psr\Http\Message\ResponseInterface;
use Psr\Http\Message\ServerRequestInterface;

readonly class UserController
{

	public function __construct(private UserUseCase $userUseCase, private UserlistView $list, private UserShowView $show)
	{
	}

	/**
	 * @throws GuzzleException
	 */
	public function list(ServerRequestInterface $request, ResponseInterface $response): ResponseInterface
	{
		$params = $request->getQueryParams();
		$context = $request->getAttribute(RequestContext::class);

		$defaultQueryParams = ['orderBy'=>'lastModified','ordering'=>'DESC'];
		$params = array_merge($defaultQueryParams, $params);

		$apiData = $this->userUseCase->list($params);

		$this->list->setContext($context);
		$this->list->index($apiData, $params);

		$response->getBody()->write($this->list->render());
		return $response;
	}

	/**
	 * @throws GuzzleException
	 */
	public function show(ServerRequestInterface $request, ResponseInterface $response): ResponseInterface
	{
		$id = $request->getAttribute('id');
		// CONTEXT
		$context = $request->getAttribute(RequestContext::class);
		// GET USE CASE (Application)
		$apiData = $this->userUseCase->show($id);
		// SEND VIEW (Http)
		$this->show->setContext($context);
		$this->show->showItem($apiData);
		// WRITE RESPONSE
		$response->getBody()->write($this->show->render());
		return $response;
	}

	/**
	 * @throws GuzzleException
	 */
	public function delete(ServerRequestInterface $request, ResponseInterface $response): ResponseInterface
	{
		$parseBody = $request->getParsedBody();
		$dataUseCase = $this->userUseCase->delete($parseBody);
		if ($dataUseCase['status'] === true) {
			return $response->withStatus(302)->withHeader('Location', '/admin/user?ntcc=' . SupportHttp::encodeCript(urlencode($dataUseCase['message'])));
		} else {
			return $response->withStatus(302)->withHeader('Location', '/admin/user?wrnc=' . SupportHttp::encodeCript(urlencode($dataUseCase['message'])));
		}
	}
}
