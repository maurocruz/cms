<?php
namespace Plinct\Cms\Http\View\User;

use Plinct\Cms\Http\View\Abstracts\TemplateViewAbstract;
use Plinct\Cms\Http\View\Component\ComponentFactory;
use Plinct\Cms\Http\View\Template\Template;

class UserlistView extends TemplateViewAbstract
{
	public function __construct(Template $template)
	{
		parent::__construct($template);

		// NAVBAR
		$navbar = ComponentFactory::navbar()
			->setTitle(_("Users"))
			->newTab("/admin/user", ComponentFactory::icon()->home())
			->newTab("/admin/user/new", ComponentFactory::icon()->plus())
			->search();
		$this->addHeader($navbar->ready());

	}

	public function index(array $data, array $params): void
	{
		if ($data['status'] === false) {
			$this->addMain(['tag'=>'p','content'=>$data['message'], 'attributes'=>['class'=>'error']]);
			return;
		}

		$items = $data['data'];
		$orderBy = $params['orderBy'];
		$ordering = $params['ordering'];
		$iconEdit = ComponentFactory::icon()->edit();

		$this->addMain(['tag'=>'p','content'=>sprintf(_("Showing %s items order by %s %s!"), count($items), $orderBy, $ordering )]);
		$table = ComponentFactory::table()
			->caption(_("Users"))
			->labels(_("Name"), _('Email'), _('Date modified'))
			->setOrderBy($orderBy)
			->setOrdering($ordering)
			->setProperties(['name','email','dateModified']);

		foreach ($items as $item) {
			$edit = "<a href='/admin/user/edit/{$item['iduser']}'>$iconEdit</a>";
			$table->addRow($edit, $item['name'],$item['email'], $item['dateModified']);
		}
		$table->setEditButton('/admin/user/edit/');

		$this->addMain($table->ready());
	}
}
