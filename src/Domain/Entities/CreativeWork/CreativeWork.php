<?php
namespace Plinct\Cms\Domain\Entities\CreativeWork;

use Plinct\Cms\Domain\Entities\Thing;

class CreativeWork extends Thing
{

	public ?int $about = null;
	public ?string $acquireLicensePage = null;
	public ?string $alternativeHeadline = null;
	public ?string $author = null;
	public ?string $copyrightHolder = null;
	public ?string $creativeWorkStatus = null;
	public ?string $datePublished = null;
	public ?string $editor = null;
	public ?string $encodingFormat = null;
	public mixed $hasPart = null;
	public ?string $headline = null;
	public mixed $isPartOf = null;
	public string $keywords = '';
	public ?string $licence = null;
	public ?string $locationCreated = null;
	public ?string $maintainer = null;
	public ?int $position = null;
	public ?string $publisher = null;
	public ?string $size = null;
	public ?string $text = null;
	public ?string $thumbnail = null;
	public string $version = '';

	public function __construct(array $value = ['@type' => 'CreativeWork'])
	{
		parent::__construct($value);

		$this->about = $value['about'] ?? null;
		$this->acquireLicensePage = $value['acquireLicensePage'] ?? null;
		$this->alternativeHeadline = $value['alternativeHeadline'] ?? null;
		$this->author = $value['author'] ?? null;
		$this->copyrightHolder = $value['copyrightHolder'] ?? null;
		$this->creativeWorkStatus = $value['creativeWorkStatus'] ?? null;
		$this->datePublished = $value['datePublished'] ?? null;
		$this->editor = $value['editor'] ?? null;
		$this->encodingFormat = $value['encodingFormat'] ?? null;
		$this->hasPart = $value['hasPart'] ?? null;
		$this->headline = $value['headline'] ?? null;
		$this->isPartOf = $value['isPartOf'] ?? null;
		$this->keywords = $value['keywords'] ?? '';
		$this->licence = $value['licence'] ?? null;
		$this->locationCreated = $value['locationCreated'] ?? null;
		$this->maintainer = $value['maintainer'] ?? null;
		$this->position = $value['position'] ?? null;
		$this->publisher = $value['publisher'] ?? null;
		$this->size = $value['size'] ?? null;
		$this->text = $value['text'] ?? null;
		$this->thumbnail = $value['thumbnail'] ?? null;
		$this->version = $value['version'] ?? '';
	}
}
