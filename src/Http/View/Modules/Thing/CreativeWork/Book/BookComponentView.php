<?php
namespace Plinct\Cms\Http\View\Modules\Thing\CreativeWork\Book;

use Plinct\Cms\Domain\Entities\CreativeWork\Book;
use Plinct\Cms\Http\View\Modules\Thing\CreativeWork\CreativeWorkComponentView;

class BookComponentView extends CreativeWorkComponentView
{

	public static function formBook(string $case = 'create', Book $book = null): array
	{
		$book = $book ?? new Book();

		$form = parent::form('book', $case);

		// FORM CREATIVE WORK
		$form = parent::formCreativeWork($form, $book, true);

		// ILLUSTRATOR
		$form->fieldsetWithInput('illustrator', $book->illustrator, _('Illustrator'));
		// BOOK FORMAT
		$form->fieldsetWithSelect('bookFormat', $book->bookFormat,[
			"AudiobookFormat" => _("Audiobook"),
			"EBook" => _("Ebook"),
			"GraphicNovel" => _("Graphic novel"),
			"Hardcover" => _("Hardcover"),
			"Pamphlet" => _("Pamphlet"),
			"Paperback" => _("Paperback"),
		],_("Book format"), ['class'=>'form-book-bookFormat']);
		// ISBN
		$form->fieldsetWithInput('isbn', $book->isbn, _('ISBN'));
		// BOOK EDITION
		$form->fieldsetWithInput('bookEdition', $book->bookEdition, _('Book edition'));
		// NUMBER OF PAGES
		$form->fieldsetWithInput('numberOfPages', $book->numberOfPages, _('Number of pages'));

		// BUTTONS
		$form->submitButtonSend();
		if ($case == 'update') {
			$form->submitButtonDelete("/admin/creativeWork/delete");
		}

		return $form->ready();
	}
}
