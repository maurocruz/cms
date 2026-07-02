<?php
namespace Plinct\Cms\Http\Controllers\Auth;

use GuzzleHttp\Exception\GuzzleException;
use Plinct\Cms\Application\Authentication\ResetPasswordUseCase;
use Plinct\Cms\Http\Support\SupportHttp;
use Psr\Http\Message\ResponseInterface;
use Psr\Http\Message\ServerRequestInterface;

readonly class ResetPasswordSendEmailController
{
	public function __construct(
		private ResetPasswordUseCase $resetPassword
	) { }

	/**
	 * @throws GuzzleException
	 */
	public function __invoke(ServerRequestInterface $request, ResponseInterface $response): ResponseInterface
	{
		$params = $request->getParsedBody();
		unset($params['submit']);
		$responseApplication = $this->resetPassword->sendEmail($params['email']);
		if ($responseApplication) {
			$message = $responseApplication;
		} else {
			$message = "An error occurred! Please notify an administrator or try again later.";
		}
		return $response->withHeader("Location", "/admin/auth/login?wrnc=" . SupportHttp::encodeCript($message))->withStatus(302);
	}
}
