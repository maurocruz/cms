<?php
namespace Plinct\Cms\Domain\Entities\Event;

use Plinct\Cms\Domain\Entities\Thing;

class Event extends Thing
{
	protected int $idEvent;
	public ?string $keywords;
	public mixed $about;
	public mixed $superEvent;
	public ?string $startDate;
	public ?string $endDate;
	public mixed $location;
	public mixed $organizer;
	public ?string $director;

	public function __construct(array $value = ['@type' => 'Event'])
	{
		parent::__construct($value);

		$this->keywords = $value['keywords'] ?? null;
		$this->about = $value['about'] ?? null;
		$this->superEvent = $value['superEvent'] ?? null;
		$this->startDate = $value['startDate'] ?? null;
		$this->endDate = $value['endDate'] ?? null;
		$this->location = $value['location'] ?? null;
		$this->organizer = $value['organizer'] ?? null;
		$this->director = $value['director'] ?? null;
	}
}
