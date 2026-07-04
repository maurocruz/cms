<?php
namespace Plinct\Cms\Domain\Entities\CreativeWork;

class WebSite extends CreativeWork
{
	public function __construct(array $value = ['@type'=>'WebSite'])
	{
		parent::__construct($value);
	}
}
