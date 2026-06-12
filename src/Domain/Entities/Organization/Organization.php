<?php
namespace Plinct\Cms\Domain\Entities\Organization;

use Plinct\Cms\Domain\Entities\Thing;

class Organization extends Thing
{
	protected int $idorganization;
	public ?int $logo;
	public mixed $location;

	public function __construct(array $value)
	{
		parent::__construct($value);

		$this->idorganization = parent::getProperty('idorganization');
		$this->logo = $value['logo'] ?? null;
		$this->location = $value['location'] ?? null;
	}
}
