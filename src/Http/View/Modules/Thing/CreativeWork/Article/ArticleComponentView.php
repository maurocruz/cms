<?php
namespace Plinct\Cms\Http\View\Modules\Thing\CreativeWork\Article;

use Plinct\Cms\Domain\Entities\CreativeWork\Article;
use Plinct\Cms\Http\View\Modules\Thing\CreativeWork\CreativeWorkComponentView;

class ArticleComponentView extends CreativeWorkComponentView
{
	public static function formArticle(Article $article = null): array
	{
		$article = $article ?? new Article();
		$idarticle = $article->id;
		$form = parent::form('article', $idarticle ? 'update' : 'create');
		// FORM CREATIVE WORK
		$form = parent::formCreativeWork($form, $article, true);
		// ARTICLE BODY
		$form->fieldsetWithTextarea('articleBody', $article->articleBody ? stripslashes($article->articleBody) : null, _('Article body'), null, ['style' => 'min-height: 300px;']);
		// ARTICLE SECTION
		$form->fieldsetWithInput('articleSection', $article->articleSection, _('Article sections'));
		// BACKSTORY
		$form->fieldsetWithTextarea('backstory', $article->backStory ? stripslashes($article->backStory) : null, _('Back story'));
		// SUBMITS
		$form->submitButtonSend();
		if ($idarticle) {
			$form->submitButtonDelete('/admin/article/delete');
		}
		return $form->ready();
	}
}
