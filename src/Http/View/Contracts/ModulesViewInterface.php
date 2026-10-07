<?php
namespace Plinct\Cms\Http\View\Contracts;

interface ModulesViewInterface
{
	public function index(array $data = null, array $queryParams = []): void;
	public function new(array $data = null, array $queryParams = []): void;
	public function edit(array $data = null, array $queryParams = []): void;
}
