<?php
namespace Plinct\Cms\Http\View\User;

use Plinct\Cms\Http\Support\SupportHttp;
use Plinct\Cms\Http\View\Abstracts\TemplateViewAbstract;
use Plinct\Cms\Http\View\Template\Template;

class UserShowView extends TemplateViewAbstract
{
	public function __construct(Template $template)
	{
		parent::__construct($template);
	}

	public function showItem(array $data = null): void
	{
		if ($data['status'] === false) {
			$this->warning($data['message']);
			return;
		}
		$data = $data['data'];
		if (empty($data)) {
			$this->warning(_('User not found'));
		} else {
			$item = $data[0];
			$name = $item['name'];
			$iduser = $item['iduser'];
			// NAVBAR
			$this->addHeader(
				SupportHttp::navbar()
					->title($name)
					->level(3)
					->ready()
			);
			// FROM USER
			$this->formUser($item);
			// PRIVILEGES
			$this->addMain(
				UserPrivilegesComponentView::privileges($iduser, $item['privileges'])
			);
		}
	}

	private function formUser(array $item): void
	{
		$iduser = $item['iduser'];
		$name = $item['name'];
		$email = $item['email'];
		$dateCreated = $item['dateCreated'];
		$dateModified = $item['dateModified'];
		$form = SupportHttp::form("form-user",['class'=>'box form-basic form-user']);
		$form->action("/admin/user/update")->method('post');
		$form->content("<h3>" . _('Edit') . ' ' . _('User') . "</h3>");
		// ID
		$form->input('iduser', $iduser, 'hidden');
		$form->fieldsetWithInput('iduser', $iduser, 'ID', 'text', null, ['disabled']);
		// name
		$form->fieldsetWithInput('name', $name, _('Name'));
		// email
		$form->fieldsetWithInput('email', $email, _("Email"));
		// created date
		$form->fieldsetWithInput('dateCreated', $dateCreated, _("Date created"), 'text', null, ['disabled']);
		// date modified
		$form->fieldsetWithInput('dateModified', $dateModified, _("Date modified"), 'text', null, ['disabled']);
		// submit buttons
		$form->submitButtonSend();
		$form->submitButtonDelete('/admin/user/delete');
		// ready
		$this->addMain($form->ready());
	}
}
