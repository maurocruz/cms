<?php
namespace Plinct\Cms\Http\View\Modules\Thing\CreativeWork\Book;

use Plinct\Cms\Http\View\Modules\Thing\CreativeWork\CreativeWorkComponentView;

class BookComponentView extends CreativeWorkComponentView
{

	public static function formBook(string $case = 'create', array $value = null): array
	{
		$form = parent::form('book', $case);

		// FORM CREATIVE WORK
		$form = CreativeWorkComponentView::formCreativeWork($form, $value, true);

		// ILLUSTRATOR
		$form->fieldsetWithInput('illustrator', $value['illustrator'] ?? null, _('Illustrator'));
		// BOOK FORMAT
		$form->fieldsetWithSelect('bookFormat', $value['bookFormat'] ?? null,[
			"AudiobookFormat" => _("Audiobook"),
			"EBook" => _("Ebook"),
			"GraphicNovel" => _("Graphic novel"),
			"Hardcover" => _("Hardcover"),
			"Pamphlet" => _("Pamphlet"),
			"Paperback" => _("Paperback"),
		],_("Book format"), ['class'=>'form-book-bookFormat']);
		// ISBN
		$form->fieldsetWithInput('isbn', $value['isbn'] ?? null, _('ISBN'));
		// BOOK EDITION
		$form->fieldsetWithInput('bookEdition', $value['bookEdition'] ?? null, _('Book edition'));
		// NUMBER OF PAGES
		$form->fieldsetWithInput('numberOfPages', $value['numberOfPages'] ?? null, _('Number of pages'));

		// BUTTONS
		$form->submitButtonSend();
		if ($case == 'update') {
			$form->submitButtonDelete("/admin/creativeWork/delete");
		}

		return $form->ready();
	}
}
