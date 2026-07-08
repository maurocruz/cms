<?php
namespace Plinct\Cms\Domain\Entities\CreativeWork;

class Collection extends CreativeWork
{
	public function __construct(array $value = ['@type' => 'Collection'])
	{
		parent::__construct($value);
	}
}
