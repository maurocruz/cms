<?php
namespace Plinct\Cms\Http\View\Modules\Thing\CreativeWork;

use Plinct\Cms\Http\Support\SupportHttp;
use Plinct\Cms\Http\View\Component\ComponentFactory;
use Plinct\Cms\Http\View\Component\Form\Form;
use Plinct\Cms\Http\View\Modules\Thing\ThingComponentView;

class CreativeWorkComponentView extends ThingComponentView
{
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

	public static function navbarParent(string $name, string $id, string $nameParent, string $idparent, array $queryStrings = null): array
	{
		return [];
	}

	public static function formSelf(Form $form, string $case = 'create', array $value = null, string $idcreativeWork = null): Form
	{
		// FORM
		$form->method('post');
		$form->action("/admin/creativeWork/$case");
		// id
		if ($idcreativeWork) {
			$form->input('idcreativeWork', $idcreativeWork, 'hidden');
		}
		// creativeWork form
		self::formCreativeWork($form, $value);

		//button
		$form->submitButtonSend();
		if ($case == 'update') {
			$form->submitButtonDelete("/admin/creativeWork/delete");
		}
		//return
		return $form;
	}

	public static function formCreativeWork(Form $form, array $value = null, bool $isChildren = false, array $excludes = [], bool $richtext = false): Form
	{
		$alternativeHeadline = $value['alternativeHeadline'] ?? null;
		$position = isset($value['position']) ? (string) $value['position'] : null;
		$publisher = isset($value['publisher']) ? (string) $value['publisher'] : null;
		$editor = isset($value['editor']) ? (string) $value['editor'] : null;
		$datePublished = $value['datePublished'] ?? null;
		$creativeWorkStatus = $value['creativeWorkStatus'] ?? null;
		// thing
		$form = ThingComponentView::formThing($form, $value);

		if ($isChildren) {
			$form->content(ComponentFactory::box()->expandingBoxWithoutContent(_("Creative work"), "form-creativeWork"));
		}
		// headline
		$form->fieldsetWithInput('headline', $value['headline'] ?? null, _('Headline'));
		// alternativeHeadline
		$form->fieldsetWithInput('alternativeHeadline', $alternativeHeadline, _('Alternative headline'));
		// text
		$form->fieldsetWithTextarea('text', $value['text'] ?? null, _('Text'));
		// author
		$author = $value['author'] ?? null;
		if (is_null($author) || is_numeric($author)) {
			$form->relationshipOneToOne('person,organization', _('Author'), 'author', $value['author'] ?? null);
		} else {
			$form->fieldsetWithInput('author', $author, _('Author'));
		}
		// copyrightHolder
		//var_dump($value['copyrightHolder']); TODO: consertar
		$form->relationshipOneToOne('person,organization',_('Copyright holder'), 'copyrightHolder', $value['copyrightHolder'] ?? null);
		// keywords
		$form->fieldsetWithInput('keywords', $value['keywords'] ?? null, _('Keywords'));
		// position
		if ($position) $form->fieldsetWithInput('position', $position, _('Position'));
		// version
		$form->fieldsetWithInput('version', $value['version'] ?? null, _('Version'));
		// size
		$form->fieldsetWithInput('size', $value['size'] ?? null, _('Size'));
		// license
		$form->fieldsetWithInput('license', $value['license'] ?? null, _('License'));
		// acquireLicensePage
		$form->fieldsetWithInput('acquireLicensePage', $value['acquireLicensePage'] ?? null, _('Acquire license page'));

		// locationCreated
		//var_dump($value['locationCreated']); TODO: consertar
		$form->relationshipOneToOne('place',_('Location created'), 'locationCreated', $value['locationCreated'] ?? null);

		// editor
		//var_dump($editor); TODO: consertar
		$form->relationshipOneToOne('person',_('Editor'), 'editor', $editor);

		// publisher
		if ($publisher) $form->fieldsetWithInput('publisher', $publisher, _('Publisher'));

		// creative work status
		$form->fieldsetWithSelect('creativeWorkStatus', $creativeWorkStatus,[
			"draft"=>_("Draft"),
			"in production"=>_("In production"),
			"suspended"=>_("Suspended"),
			"Waiting for review"=>_("Waiting for review"),
			"published"=>_("Published")
		],_("Creative work status"), ['class'=>'form-creativeWork-creativeWorkStatus']);

		// datePublished
		if ($datePublished) {
			$form->fieldsetWithInput('datePublished', $datePublished, _('Date published'), 'datetime-local', null, ['disable']);
		}
		if ($isChildren) {
			$form->content("</div>");
		}
		return $form;
	}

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
