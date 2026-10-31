<?php
namespace Plinct\Cms\Domain\Entities\CreativeWork;

class Certification extends CreativeWork
{
	public ?string $auditDate;
	public ?string $certificationIdentification;
	public int $certificationStatus;
	public ?string $datePublished;
	public ?string $expires;
	public int $issuedBy;

	public function __construct(array $value = ['@type' => 'Certification'])
	{
		parent::__construct($value);

		$this->auditDate = $value['auditDate'] ?? null;
		$this->certificationIdentification = $value['certificationIdentification'] ?? null;
		$this->certificationStatus = $value['certificationStatus'] ?? 0;
		$this->datePublished = $value['datePublished'] ?? null;
		$this->expires = $value['expires'] ?? null;
		$this->issuedBy = $value['issuedBy'] ?? 0;
	}
}
