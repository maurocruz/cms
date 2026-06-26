<?php
namespace Plinct\Cms\Http\ExceptionHandlers;

use RuntimeException;
use Throwable;

class ApiException extends RuntimeException
{
	public function __construct(
		private readonly array $context = [],
		int $code = 0,
		?Throwable $previous = null
	) {
		$message = $context['message'] ?? 'Unknown error';
		parent::__construct($message, $code, $previous);
	}

	public function getContext(): array
	{
		return $this->context;
	}
}
