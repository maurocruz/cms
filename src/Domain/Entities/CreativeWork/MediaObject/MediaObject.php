<?php
namespace Plinct\Cms\Domain\Entities\CreativeWork\MediaObject;

use Plinct\Cms\Domain\Entities\CreativeWork\CreativeWork;

class MediaObject extends CreativeWork
{

	public ?int $bitrate = null;
	public ?string $duration = null;
	public ?string $contentSize = null;
	public string $contentUrl;
	public ?string $encodingFormat = null;
	public ?int $height = null;
	public ?int $width = null;
	public string $uploadDate;

	public function __construct(array $value = ['@type' => 'MediaObject'])
	{
		parent::__construct($value);

		$this->bitrate = $value['bitrate'] ?? null;
		$this->duration = $value['duration'] ?? null;
		$this->contentSize = $value['contentSize'] ?? null;
		$this->contentUrl = $value['contentUrl'] ?? '';
		$this->encodingFormat = $value['encodingFormat'] ?? null;
		$this->height = $value['height'] ?? null;
		$this->width = $value['width'] ?? null;
		$this->uploadDate = $value['uploadDate'] ?? date('Y-m-d H:i:s');
	}
}
