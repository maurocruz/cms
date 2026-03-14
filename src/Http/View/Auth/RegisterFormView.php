<?php
namespace Plinct\Cms\Http\View\Auth;

use Plinct\Cms\Http\View\Abstracts\TemplateViewAbstract;
use Plinct\Cms\Http\View\Component\ComponentFactory;

class RegisterFormView extends TemplateViewAbstract
{

	public function index(array $data = null): void
	{
		$name = $data['name'] ?? null;
		$email = $data['email'] ?? null;
		$form = ComponentFactory::form('form-register',['class'=>'form formPadrao form-register']);
		$form->action('/admin/auth/register')->method('post');
		$form->addMandatories(['name','email','password','passwordConfirm']);
		$form->content("<h3>"._('Sign on')."</h3>");
		// NAME
		$form->fieldsetWithInput('name', $name, _('Name'));
		// EMAIL
		$form->fieldsetWithInput('email', $email, 'Email', 'email');
		// PASSWORD
		$form->fieldsetWithInput('password', null, _('Password'),'password');
		// CONFIRM PASSWORD
		$form->fieldsetWithInput('passwordConfirm', null, _('Confirm password'),'password');
		// SUBMIT
		$form->input('submit', _('Send'),'submit');
		// RESPONSE
		$this->addMain($form->ready());
	}
}
