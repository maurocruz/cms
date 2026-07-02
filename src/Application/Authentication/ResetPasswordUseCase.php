<?php
namespace Plinct\Cms\Application\Authentication;

use GuzzleHttp\Exception\GuzzleException;
use Plinct\Cms\Application\Abstracts\UseCaseAbstract;
use Plinct\Cms\Infrastructure\Auth\ApiAuthProvider;
use Psr\Container\ContainerExceptionInterface;
use Psr\Container\ContainerInterface;
use Psr\Container\NotFoundExceptionInterface;

class ResetPasswordUseCase extends UseCaseAbstract
{
	private string $urlToResetPassword;

	public function __construct(
		ContainerInterface $container,
		private readonly ApiAuthProvider $apiAuthProvider
	)	{
		$settings = [];
		try {
			$settings = $container->get('settings');
		} catch (NotFoundExceptionInterface|ContainerExceptionInterface $e) {
			error_log($e->getMessage());
		}
		$this->urlToResetPassword = $settings['urlToResetPassword'] ?? '';
	}

	/**
	 * @throws GuzzleException
	 */
	public function sendEmail(string $email)
	{
		$mailHost = $_ENV['MAIL_HOST'] ?? null;
		$mailUsername = $_ENV['MAIL_USERNAME'] ?? null;
		$mailPassword = $_ENV['MAIL_PASSWORD'] ?? null;

		$responseApiData = null;
		if ($mailHost && $mailUsername && $mailPassword && $this->urlToResetPassword) {
			$responseApiData = $this->apiAuthProvider->resetPassword($email, $mailHost, $mailUsername, $mailPassword, $this->urlToResetPassword);
		}
		if ($this->isSuccess($responseApiData)) {
			return $responseApiData['data']['message'];
		} else {
			return false;
		}
	}
}
