<?php
namespace Plinct\Cms\Domain\Entities;

use InvalidArgumentException;

class Thing
{
	public ?string $idthing;
	public ?string $id;
	public ?string $type;
	public ?string $name;
	public ?string $alternateName = null;
	public ?string $description = null;
	public ?string $disambiguatingDescription = null;
	public ?string $url = null;
	public ?string $image = null;
	public ?string $dateRegistered;
	public ?string $lastModified;

	private array $properties;

	public function __construct(array $value)
	{
		if (!array_key_exists('@type', $value)) {
			throw new InvalidArgumentException('O tipo da entidade não existe');
		}

		$this->type = $value['@type'];
		$this->name = $value['name'] ?? null;
		$this->alternateName = $value['alternateName'] ?? null;
		$this->description = $value['description'] ?? null;
		$this->disambiguatingDescription = $value['disambiguatingDescription'] ?? null;
		$this->url = $value['url'] ?? null;
		$this->image = $value['image'] ?? null;

		$this->properties = array_column($value['identifier'] ?? [],'value', 'name');
		$this->idthing = $this->properties['idthing'] ?? null;
		$this->id = $this->properties['id'.lcfirst($this->type)] ?? $this->properties['id'] ?? null;
		$this->dateRegistered = array_key_exists('dateRegistered', $this->properties) ? $this->properties['dateRegistered'] : null;
		$this->lastModified = array_key_exists('lastModified', $this->properties) ? $this->properties['lastModified'] : null;
	}

	public function getProperty(string $name)
	{
		return $this->properties[$name] ?? null;
	}
}
