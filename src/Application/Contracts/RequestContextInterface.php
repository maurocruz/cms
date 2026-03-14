<?php
namespace Plinct\Cms\Application\Contracts;

use Plinct\Cms\Domain\User\Userlogged;

interface RequestContextInterface
{
	public function getUser(): ?Userlogged;
}
