<?php
namespace Plinct\Cms\Domain\Entities\Organization;

use Plinct\Cms\Domain\Entities\Thing;

class Organization extends Thing
{
	public ?int $logo;
	public ?string $legalName;
	public ?string $taxId;
	public ?string $hasOfferCatalog;
	public mixed $location;
	public ?string $areaServed;

	public function __construct(array $value = ['@type' => 'Organization'])
	{
		parent::__construct($value);

		$this->logo = $value['logo'] ?? null;
		$this->location = $value['location'] ?? null;
		$this->legalName = $value['legalName'] ?? null;
		$this->taxId = $value['taxId'] ?? null;
		$this->hasOfferCatalog = $value['hasOfferCatalog'] ?? null;
		$this->areaServed = $value['areaServed'] ?? null;
	}
}
