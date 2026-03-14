<?php
namespace Plinct\Cms\Domain\User;

class UserDomain
{
	protected int $iduser;
	public string $name;
	public string $email;
	protected string $password;
	protected string $dateCreated;
	protected string $dateModified;

	public static array $privileges;


	public const array FUNCTIONS = [
		'1'=>'visitor',
		'2'=>'collaborator',
		'3'=>'moderator',
		'4'=>'administrator',
		'5'=>'super'
	];

	public static function isLogged(): bool
	{

		return false;
	}

	public static function comparePrivileges(array $privileges, int $function, string $action, string $namespace): bool
	{
		if ($privileges) {
			foreach ($privileges as $privilege) {
				if ($privilege['function'] == $function && $privilege['action'] == $action && $privilege['namespace'] == $namespace) {
					return true;
				}
			}
		}
		return false;
	}
}
