<?php
namespace Plinct\Cms\Domain\Entities\Organization;

class LocalBusiness extends Organization
{
	public ?string $openingHours = null;
	public ?string $paymentAccepted = null;

	public function __construct(array $value = ['@type' => 'LocalBusiness'])
	{
		parent::__construct($value);

		$this->openingHours = $value['openingHours'] ?? null;
		$this->paymentAccepted = $value['paymentAccepted'] ?? null;
	}
}
