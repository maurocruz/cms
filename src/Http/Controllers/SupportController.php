<?php
namespace Plinct\Cms\Http\Controllers;

use Plinct\Cms\Http\View\Contracts\ModulesViewInterface;
use Plinct\Cms\Http\View\Contracts\TemplateInterface;

class SupportController
{

	public static function returnEditClause(ModulesViewInterface|TemplateInterface $view, array $data): void
	{
		if ($data['status'] === true) {
			$view->edit($data['data'][0]);
		} else {
			$view->warning($data['message']);
		}
	}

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
}
