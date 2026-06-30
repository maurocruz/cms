<?php
namespace Plinct\Cms\Domain\Entities\CreativeWork\MediaObject;

class VideoObject extends MediaObject
{
	public function __construct(array $value = ['@type' => 'VideoObject'])
	{
		parent::__construct($value);
	}
}
