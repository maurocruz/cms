<?php
namespace Plinct\Cms\Domain\Entities\Intangible;

use Plinct\Cms\Domain\Entities\Organization\Organization;
use Plinct\Cms\Domain\Entities\Thing;

class Invoice extends Thing
{
	public mixed $customer;
	public mixed $provider;
	public int $referencesOrder;
	public float $totalPaymentDue;
	public string $scheduledPaymentDate;
	public string $paymentDueDate;
	public string $paymentStatus;

	public function __construct(array $value)
	{
		$value['@type'] = 'Invoice';

		parent::__construct($value);

		// CUSTOMER
		if (is_array($value['customer']) && $value['customer']['@type'] === 'Organization') {
			$this->customer = new Organization($value['customer']);
		} else {
			$this->customer = $value['customer'] ?? null;
		}

		// PROVIDER
		if (is_array($value['provider']) && $value['provider']['@type'] === 'Organization') {
			$this->provider = new Organization($value['provider']);
		} else {
			$this->provider = $value['provider'] ?? null;
		}

		$this->referencesOrder = $value['referencesOrder'] ?? null;
		$this->totalPaymentDue = $value['totalPaymentDue'] ?? null;
		$this->scheduledPaymentDate = $value['scheduledPaymentDate'] ?? null;
		$this->paymentDueDate = $value['paymentDueDate'] ?? null;
		$this->paymentStatus = $value['paymentStatus'] ?? null;
	}
}
