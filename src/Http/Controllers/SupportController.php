<?php
namespace Plinct\Cms\Http\Controllers;

use Plinct\Cms\Http\View\Contracts\ModulesViewInterface;
use Plinct\Cms\Http\View\Contracts\TemplateInterface;

class SupportController
{
	/**
	 * @param ModulesViewInterface|TemplateInterface $view
	 * @param array $data
	 * @return void
	 */
	public static function returnEditClause(ModulesViewInterface|TemplateInterface $view, array $data): void
	{
		if ($data['status'] === true) {
			if (isset($data['data'][0])) {
				$view->edit($data['data'][0]);
			} else {
				$view->warning(_('Item not found'));
			}
		} else {
			$view->warning($data['message']);
		}
	}

	/**
	 * @param string $type
	 * @param string|null $id
	 * @param array $queryparams
	 * @return array|string[]
	 */
	public static function parseParams(string $type, string $id = null, array $queryparams = []): array
	{
		if ($id) {
			$params = ["id$type" => $id] + $queryparams;
		} elseif ($queryparams) {
			$params = $queryparams;
		} else {
			$params = [];
		}
		return $params;
	}

	/**
	 * @param array $params
	 * @return array
	 */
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
}
