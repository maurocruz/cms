<?php
namespace Plinct\Cms\Http\View\Modules\Thing\CreativeWork\Article;

use Plinct\Cms\Domain\Entities\CreativeWork\Article;
use Plinct\Cms\Http\View\Component\ComponentFactory;
use Plinct\Cms\Http\View\Modules\Thing\CreativeWork\CreativeWorkView;
use Plinct\Cms\Http\View\Modules\Thing\ThingComponentView;
use Plinct\Cms\Http\View\Template\Template;

class ArticleView extends CreativeWorkView
{
	public function __construct(Template $template)
	{
		parent::__construct($template);

		$this->addHeader(
			ThingComponentView::navbarMaster('Article', 3)
		);
	}

	public function index(array $data = null): void
	{
		$this->addMain(
			ComponentFactory::reactShell('article')->setOrderBy('datePublished')->setOrdering('desc')->ready()
		);
	}

	public function edit(array $data = null): void
	{
		$article = new Article($data);
		// NAVBAR
		$this->addHeader(
			ThingComponentView::navbarThing($article,3)
		);
		// FORM
		$this->addMain(
			ComponentFactory::box()->simpleBox(
				ArticleComponentView::formArticle($article)
			)
		);
	}
}
