<?php

namespace Plinct\Cms\Domain\Entities\CreativeWork\MediaObject;

class ImageObject extends MediaObject
{
	public ?string $caption = null;
	public ?int $representativeOfPage = null;

	public function __construct(array $value = ['@type' => 'ImageObject'])
	{
		parent::__construct($value);

		$this->caption = $value['caption'] ?? null;
		$this->representativeOfPage = $value['representativeOfPage'] ?? null;
	}
}
