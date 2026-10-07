<?php
namespace Plinct\Cms\Http\View\Modules\Thing\Intangible\Invoice;

use Plinct\Cms\Domain\Entities\Organization\Organization;
use Plinct\Cms\Http\Support\SupportHttp;
use Plinct\Cms\Http\View\Component\ComponentFactory;
use Plinct\Cms\Http\View\Modules\Thing\Intangible\Order\OrderComponentView;
use Plinct\Cms\Http\View\Modules\Thing\Organization\OrganizationComponentView;
use Plinct\Cms\Http\View\Modules\Thing\ThingView;

class InvoiceView extends ThingView
{
	public function indexInvoice(array $data = null, array $queryParams = null): void
	{
		if (isset($data[0])) {
			$value = $data[0];
			if ($value['@type'] === 'Organization') {
				$organization = new Organization($value);
				$this->addHeader([
					OrganizationComponentView::navbarMasterOrganization(),
					OrganizationComponentView::navbarItemOrganization($organization),
					OrderComponentView::navbarOrderMaster($organization),
					ComponentFactory::navbar()
						->title(_('Invoice'))
						->type('invoice')
						->level(5)
						->newTab("/admin/invoice?provider=$organization->idthing", _('All invoices'))
						->newTab("/admin/invoice?provider=$organization->idthing&paymentStatus=paymentDue", _('Invoices due'))
						->newTab("/admin/invoice?provider=$organization->idthing&paymentStatus=paymentDue&scheduledPaymentDate=<curdate", _("Invoices overdue"))
						->ready()
				]);

				// MAIN
				$reactShell = SupportHttp::reactShell('invoice')->setDataset('provider',$organization->idthing);
				if (isset($queryParams['paymentStatus'])) {
					$reactShell->setDataset('paymentStatus',$queryParams['paymentStatus']);
				}
				if (isset($queryParams['scheduledPaymentDate'])) {
					$reactShell->setDataset('scheduledPaymentDate',$queryParams['scheduledPaymentDate']);
				}
				$this->addMain($reactShell->ready());
			}
		}
	}
}
