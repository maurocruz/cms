<?php
namespace Plinct\Cms\Domain\Entities\CreativeWork;

class Article extends CreativeWork
{
	public ?string $articleBody = null;
	public ?string $articleSection = null;
	public ?string $backStory = null;

	public function __construct(array $value = ['@type' => 'Article'])
	{
		parent::__construct($value);

		$this->articleBody = $value['articleBody'] ?? null;
		$this->articleSection = $value['articleSection'] ?? null;
		$this->backStory = $value['backStory'] ?? null;
	}
}
