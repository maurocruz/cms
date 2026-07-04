<?php
namespace Plinct\Cms\Domain\Entities\CreativeWork;

class WebPage extends CreativeWork
{
	public ?string $breadcrumb;

	public function __construct(array $value = ['@type' => 'WebPage'])
	{
		parent::__construct($value);

		$this->breadcrumb = $value['breadcrumb'] ?? null;
	}
}
