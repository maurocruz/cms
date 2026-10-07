<?php
namespace Plinct\Cms\Domain\Entities\Intangible;

use Plinct\Cms\Domain\Entities\Organization\Organization;
use Plinct\Cms\Domain\Entities\Thing;

class Order extends Thing
{
	public mixed $seller;
	public mixed $customer;
	public ?string $orderDate;
	public ?string $orderStatus;
	public ?string $paymentDueDate;
	public ?string $discount;
	public ?string $tags;

	public function __construct(array $value)
	{
		$value['@type'] = 'Order';

		parent::__construct($value);

		// SELLER
		if (is_array($value['seller']) && $value['seller']['@type'] === 'Organization') {
			$this->seller = new Organization($value['seller']);
		} else {
			$this->seller = $value['seller'] ?? null;
		}
		// CUSTOMER
		if (isset($value['customer']) && is_array($value['customer']) && $value['customer']['@type'] === 'Organization') {
			$this->customer = new Organization($value['customer']);
		} else {
			$this->customer = $value['customer'] ?? null;
		}

		$this->orderDate = $value['orderDate'] ?? null;
		$this->orderStatus = $value['orderStatus'] ?? null;
		$this->paymentDueDate = $value['paymentDueDate'] ?? null;
		$this->discount = $value['discount'] ?? null;
		$this->tags = $value['tags'] ?? null;
	}
}
