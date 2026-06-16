<?php
namespace Plinct\Cms\Domain\Entities\CreativeWork;

class Book extends CreativeWork
{
	public ?string $bookFormat = null;
	public ?int $illustrator = null;
	public ?string $isbn = null;
	public ?string $bookEdition = null;
	public ?string $numberOfPages = null;

	public function __construct(array $value = ['@type' => 'Book'])
	{
		parent::__construct($value);

		$this->bookFormat = $value['bookFormat'] ?? null;
		$this->illustrator = $value['illustrator'] ?? null;
		$this->isbn = $value['isbn'] ?? null;
		$this->bookEdition = $value['bookEdition'] ?? null;
		$this->numberOfPages = $value['numberOfPages'] ?? null;
	}
}
