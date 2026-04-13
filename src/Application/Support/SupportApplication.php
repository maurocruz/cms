<?php
namespace Plinct\Cms\Application\Support;

use Plinct\Tool\ToolBox;
use Plinct\Tool\TypeBuilder;

class SupportApplication
{

	public static function returnsActions(string $action, array $data): array
	{
		if ($data['status'] === true) {
			return ['status' => true, 'message'=>"Module $action successfully", 'data'=>$data['data'][0]];
		} else {
			return ['status' => false, 'message'=>$data['message'], 'data' => $data];
		}
	}

	public static function sanitizeParams(array $params): array
	{
		$newParams = [];
		foreach ($params as $key => $value) {
			// ELIMINA ESPAÇOS EM BRANCO
			if (is_string($value)) {
				$value = trim($value, " \t\n\r\0\x0B");
				// EXCLUI O SUBMIT
				if ($key === 'submit') continue;
			} elseif (is_array($value)) {
				$value = self::sanitizeParams($value);
			}

			$newParams[$key] = $value;
		}

		return $newParams;
	}

	/**
	 * @param array $value
	 * @return TypeBuilder
	 */
	public static function typeBuilder(array $value): TypeBuilder
	{
		return ToolBox::typeBuilder($value);
	}
}
