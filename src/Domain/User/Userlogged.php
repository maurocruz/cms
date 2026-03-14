<?php
namespace Plinct\Cms\Domain\User;

class Userlogged extends UserDomain
{
	private string $token;

	/**
	 * @param int $iduser
	 * @param string $username
	 * @param string $token
	 * @param array $privileges
	 */
	public function __construct(int $iduser, string $username, string $token, array $privileges = []) {
		$this->iduser = $iduser;
		$this->name = $username;
		$this->token = $token;
		parent::$privileges = $privileges;
	}

	/**
	 * @return int
	 */
	public function getIduser(): int
	{
		return $this->iduser;
	}

	/**
	 * @return string
	 */
	public function getUsername(): string
	{
		return $this->name;
	}

	/**
	 * @return string
	 */
	public function getToken(): string
	{
		return $this->token;
	}

	/**
	 * @param int $function
	 * @param string $actions
	 * @param string $namespace
	 * @return bool
	 */
	public static function hasPrivilege(int $function, string $actions, string $namespace): bool
	{
		if (parent::$privileges === null) return false;
		foreach (parent::$privileges as $value) {
			$functionValue = $value['function'];
			$actionsValue = $value['action'];
			$namespaceValue = $value['namespace'];
			if ($functionValue == 5 && $actionsValue == 'crud' && $namespaceValue == 'all') {
				return true;
			}
			return $functionValue >= $function && str_contains($actionsValue, $actions) && (str_contains(strtolower($namespaceValue), strtolower($namespace)) || $namespaceValue == 'all');
		}
		return false;
	}

	/**
	 * @return array
	 */
	public static function getPrivileges(): array
	{
		return parent::$privileges;
	}
}
