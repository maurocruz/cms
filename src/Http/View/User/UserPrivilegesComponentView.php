<?php
namespace Plinct\Cms\Http\View\User;

use Plinct\Cms\Application\Context\RequestContext;
use Plinct\Cms\Domain\User\UserDomain;
use Plinct\Cms\Domain\User\Userlogged;
use Plinct\Cms\Http\View\Abstracts\TemplateViewAbstract;
use Plinct\Cms\Http\View\Component\ComponentFactory;

class UserPrivilegesComponentView extends TemplateViewAbstract
{
	public static function privileges(int $iduser, array $data = null): array
	{
		$content = [];
		// USER PRIVILEGES FORM
		if ($data) {
			foreach ($data as $valuePrivileges) {
				$content[] = ComponentFactory::box()->simpleBox(self::privilegesForm('update', $valuePrivileges));
			}
		}
		// NEW PRIVILEGES FORM
		if (UserDomain::comparePrivileges(Userlogged::getPrivileges(), 5, 'crud', 'all')) {
			$content[] = ComponentFactory::box()->simpleBox(self::privilegesForm('create', ['iduser'=>$iduser]), _('Add new'));
		} else {
			$content[] = "<p class='warning'>"._('You do not have privileges to access this area!')."</p>";
		}
		return ComponentFactory::box()->expandingBox(_('Privileges'),$content);
	}

	/**
	 * @param string $case
	 * @param array|null $value
	 * @return array
	 */
	private static function privilegesForm(string $case = 'create', array $value = null): array
	{
		$iduser_privileges = $value['iduser_privileges'] ?? null;
		$iduser = $value['iduser'] ?? null;
		$function = $value['function'] ?? null;
		$action = $value['action'] ?? null;
		$namespace = $value['namespace'] ?? null;
		$userCreator = $value['userCreator'] ?? null;
		$form = ComponentFactory::form("form-privileges",['class'=>'form-basic form-user-privileges'])
			->action("/admin/user/privileges/$case")->method('post');
		// HIDDEN
		$form->input('iduser', (string) $iduser, 'hidden');
		if ($iduser_privileges) {
			$form->input('iduser_privileges', (string) $iduser_privileges, 'hidden');
		}

		// FUNCTION
		$translate = array_map(function ($value) { return _($value); }, UserDomain::FUNCTIONS);
		$form->fieldsetWithSelect('function', $function, $translate, _('Function') );

		// ACTION
		$map = ['c'=>'create','r'=>'read','u'=>'update','d'=>'delete'];
		$valuesChecked = [];
		if ($action) {
			foreach (str_split($action) as $char) {
				if (isset($map[$char])) {
					$valuesChecked[$char] = $map[$char];
				}
			}
		}
		$form->fieldsetWithCheckbox('action', $map, $valuesChecked, _('Action'));

		// NAMESPACE
		$items = [];
		foreach (RequestContext::getModulesAvailable() as $valueModule) {
			$items[$valueModule] = $valueModule;
		}
		$items['all'] = 'all';
		$valuesChecked = [];
		if (is_string($namespace)) {
			foreach (explode(',', $namespace) as $char) {
				if (in_array($char, RequestContext::getModulesAvailable())) {
					$valuesChecked[$char] = $char;
				}
			}
			if ($namespace && empty($valuesChecked)) {
				$valuesChecked[$namespace] = $namespace;
			}
		}
		$form->fieldsetWithCheckbox('namespace', $items, $valuesChecked, _('Namespace'));

		// BUTTONS
		$form->submitButtonSend();
		if($case == 'update') {
			$form->submitButtonDelete('/admin/user/privileges/delete');
		}
		//USE CREATOR
		if (is_array($userCreator)) {
			$form->content("<p class='userCreator'>". _('Privileged by:') . $userCreator['name']."</p>");
		}
		// ready
		return $form->ready();
	}
}
