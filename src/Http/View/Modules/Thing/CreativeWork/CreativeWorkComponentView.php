<?php
namespace Plinct\Cms\Http\View\Modules\Thing\CreativeWork;

use Plinct\Cms\Domain\Entities\CreativeWork\CreativeWork;
use Plinct\Cms\Http\Support\SupportHttp;
use Plinct\Cms\Http\View\Component\ComponentFactory;
use Plinct\Cms\Http\View\Component\Form\Form;
use Plinct\Cms\Http\View\Modules\Thing\ThingComponentView;

class CreativeWorkComponentView extends ThingComponentView
{
	/**
	 * @param array|null $querystrings
	 * @return array
	 */
	public static function navbar(array $querystrings = null): array
	{
		$navbar = ComponentFactory::navbar()
			->type('creativeWork')
			->setTitle(_('Creative work'))
			->newTab('/admin/creativeWork',  ComponentFactory::icon()->home())
			->newTab('/admin/creativeWork/new',  ComponentFactory::icon()->plus())
			->setModulesAvailable(['Article','Book','Certification','Collection','MediaObject','Review','WebPage','WebPageElement','WebSite'])
			->search();
		return $navbar->ready();
	}

	/**
	 * @param string $name
	 * @param string $id
	 * @param string $nameParent
	 * @param string $idparent
	 * @param array|null $queryStrings
	 * @return array
	 */
	public static function navbarParent(string $name, string $id, string $nameParent, string $idparent, array $queryStrings = null): array
	{
		return [];
	}

	/**
	 * @param CreativeWork|null $creativeWork
	 * @return Form
	 */
	public static function formSelf(CreativeWork $creativeWork = null): Form
	{
		$creativeWork = $creativeWork ?? new CreativeWork();

		$idcreativeWork = $creativeWork->id;
		// FORM
		$form = parent::form('creativeWork', $idcreativeWork ? 'update' : 'create');

		// id
		if ($idcreativeWork) {
			$form->input('idcreativeWork', $idcreativeWork, 'hidden');
		}
		// creativeWork form
		self::formCreativeWork($form, $creativeWork);

		//button
		$form->submitButtonSend();
		if ($idcreativeWork) {
			$form->submitButtonDelete("/admin/creativeWork/delete");
		}
		//return
		return $form;
	}

	public static function formCreativeWork(Form $form, CreativeWork $creativeWork = null, bool $isChildren = false, array $excludes = [], bool $richtext = false): Form
	{
		// thing
		$form = parent::formThing($form, $creativeWork, $isChildren, $excludes, $richtext);

		// DIV WRAPPER
		$form->content(ComponentFactory::box()->expandingBoxWithoutContent(_("Creative work"), "form-creativeWork", !$isChildren));

		// headline
		$form->fieldsetWithInput('headline', $creativeWork->headline, _('Headline'));
		// alternativeHeadline
		$form->fieldsetWithInput('alternativeHeadline', $creativeWork->alternativeHeadline, _('Alternative headline'));
		// text
		$form->fieldsetWithTextarea('text', $creativeWork->text, _('Text'));
		// author
		$author = $creativeWork->author;
		if (is_null($author) || is_numeric($author)) {
			$form->relationshipOneToOne('person,organization', _('Author'), 'author', $author);
		} else {
			$form->fieldsetWithInput('author', $author, _('Author'));
		}
		// copyrightHolder
		//var_dump($value['copyrightHolder']); TODO: consertar
		$form->relationshipOneToOne('person,organization',_('Copyright holder'), 'copyrightHolder', $creativeWork->copyrightHolder);
		// keywords
		$form->fieldsetWithInput('keywords', $creativeWork->keywords, _('Keywords'));
		// position
		if ($creativeWork->position) $form->fieldsetWithInput('position', $creativeWork->position, _('Position'));
		// version
		$form->fieldsetWithInput('version', $creativeWork->version, _('Version'));
		// size
		$form->fieldsetWithInput('size', $creativeWork->size, _('Size'));
		// license
		$form->fieldsetWithInput('license', $creativeWork->licence, _('License'));
		// acquireLicensePage
		$form->fieldsetWithInput('acquireLicensePage', $creativeWork->acquireLicensePage, _('Acquire license page'));
		// locationCreated
		$form->relationshipOneToOne('place',_('Location created'), 'locationCreated', $creativeWork->locationCreated);
		// editor
		$form->relationshipOneToOne('person',_('Editor'), 'editor', $creativeWork->editor);
		// publisher
		if ($creativeWork->publisher) $form->fieldsetWithInput('publisher', $creativeWork->publisher, _('Publisher'));
		// creative work status
		$form->fieldsetWithSelect('creativeWorkStatus', $creativeWork->creativeWorkStatus,[
			"draft"=>_("Draft"),
			"in production"=>_("In production"),
			"suspended"=>_("Suspended"),
			"Waiting for review"=>_("Waiting for review"),
			"published"=>_("Published")
		],_("Creative work status"), ['class'=>'form-creativeWork-creativeWorkStatus']);
		// datePublished
		if ($creativeWork->datePublished) {
			$form->fieldsetWithInput('datePublished', $creativeWork->datePublished, _('Date published'), 'datetime-local', null, ['disable']);
		}
		// close div wrapper
		$form->content("</div>");

		return $form;
	}

	/**
	 * @param array|null $valueIsPartOf
	 * @return array
	 */
	public static function tableIsPartOf(array $valueIsPartOf = null): array
	{
		$table = ComponentFactory::table(['class' => 'table-isPartOf']);
		if ($valueIsPartOf) {
			$table->caption(_('Is part of'));
			$table->labels(
				_('Edit'),
				_('Type'),
				_('Name'),
				_(SupportHttp::camelCaseToSentence('encodingFormat')),
				_('Date modified')
			);
			foreach ($valueIsPartOf as $isPartOf) {
				$tbIsPartOf = SupportHttp::typeBuilder($isPartOf);
				$typeIsPartOf = $tbIsPartOf->getType();
				$idIsPartOf = $tbIsPartOf->getIdthing();
				$name = $tbIsPartOf->getValue('name');
				$encodingFormat = $tbIsPartOf->getValue('encodingFormat');
				$lastModified = $tbIsPartOf->getPropertyValue('lastModified');
				$table->addRow(
					"<a href='/admin/". lcfirst($typeIsPartOf). "/show/$idIsPartOf'>" . ComponentFactory::icon()->edit(18, 18) . "</a>",
					$typeIsPartOf,
					$name,
					$encodingFormat,
					SupportHttp::dateTime($lastModified)->readyDateTimeWithLiteral(),
				);
			}
		}
		return $table->ready();
	}
}
