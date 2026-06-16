<?php
namespace Plinct\Cms\Domain\Entities\Action;

use DateTime;
use Plinct\Cms\Domain\Entities\Thing;

class Action extends Thing
{
	public ?string $actionProcess = null;
	public string $actionStatus;
	public ?int $agent = null;
	public ?string $endTime = null;
	public mixed $object = null;
	public ?int $provider = null;
	public ?string $result = null;
	public string $startTime;
	public ?string $targetCollection = null;

	public function __construct(array $data = ['@type' => 'Action'])
	{
		parent::__construct($data);

		$this->actionProcess = $data['actionProcess'] ?? null;
		$this->actionStatus = $data['actionStatus'] ?? "PotentialActionStatus";
		$this->agent = $data['agent'] ?? null;
		$this->endTime = $data['endTime'] ?? null;
		$this->object = $data['object'] ?? null;
		$this->provider = $data['provider'] ?? null;
		$this->result = $data['result'] ?? null;
		$date = new DateTime();
		$this->startTime = $data['startTime'] ?? $date->format('Y-m-d H:i:s');
		$this->targetCollection = $data['targetCollection'] ?? null;
	}

}
