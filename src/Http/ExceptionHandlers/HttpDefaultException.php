<?php
namespace Plinct\Cms\Http\ExceptionHandlers;

use Plinct\Cms\Application\Context\RequestContext;
use Plinct\Cms\Http\View\Template\Template;
use Psr\Http\Message\ResponseInterface;
use Psr\Http\Message\ServerRequestInterface;
use Slim\Psr7\Response;
use Throwable;

readonly class HttpDefaultException
{
	public function __construct(
		private Template $template
	) { }

	public function __invoke(ServerRequestInterface $request, Throwable $exception, bool $displayErrorDetails, bool $logErrors, bool $logErrorDetails): Response|ResponseInterface
	{
		$context = $request->getAttribute(RequestContext::class);
		$this->template->setContext($context);

		$status = $exception->getCode() !== 0 ? $exception->getCode() : 500;
		$message = $exception->getMessage();

		$this->template->addMain("<p class='warning'>$message</p>");

		if ($exception instanceof ApiException) {
			$context = $exception->getContext();
			$this->template->addMain("<dl class='exception-context'>");
			$this->writeContextData($context);
			$this->template->addMain("</dl>");
		}

		$response = new Response();
		$response = $response->withStatus($status);
		$response->getBody()->write($this->template->render());
		return $response;
	}

	private function writeContextData($context): void
	{
		if (is_array($context)) {
			foreach ($context as $key => $value) {
				if (is_string($value)) {
					$this->template->addMain("<dt>$key</dt><dd>$value</dd>");
				} elseif (is_array($value)) {
					$this->writeContextData($value);
				}
			}
		}
	}
}
