<?php
namespace Plinct\Cms\Domain\Entities\CreativeWork;

class WebPageElement extends CreativeWork
{
	public ?string $cssSelector = null;

	public function __construct(array $value = ['@type' => 'WebPageLement'])
	{
		parent::__construct($value);

		$this->cssSelector = $value['@cssSelector'] ?? null;
	}
}
