<?php
namespace Plinct\Cms\Domain\Entities\Place;

use Plinct\Cms\Domain\Entities\Thing;

class Place extends Thing
{
	public mixed $geo;
	public ?string $keywords;
	public bool $publicAccess;

	public function __construct(array $value = ['@type' => 'Place'])
	{
		parent::__construct($value);

		$this->geo = $value['geo'] ?? null;
		$this->keywords = $value['keywords'] ?? null;
		$this->publicAccess = isset($value['publicAccess']);
	}
}
