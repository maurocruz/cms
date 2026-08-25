<?php
namespace Plinct\Cms\Http\View\Modules\Thing\Intangible\Order;

use Plinct\Cms\Domain\Entities\Intangible\Order;
use Plinct\Cms\Domain\Entities\Organization\Organization;
use Plinct\Cms\Http\Support\SupportHttp;
use Plinct\Cms\Http\View\Modules\Thing\Organization\OrganizationComponentView;
use Plinct\Cms\Http\View\Modules\Thing\ThingComponentView;
use Plinct\Cms\Http\View\Modules\Thing\ThingView;

class OrderView extends ThingView
{
	public function index(array $data = null, array $queryParams = null): void
	{
		if ($data['status'] === false) {
			$this->warning($data['message']);
		} else {
			$value = $data['data']['seller'] ?? null;
			if (!$value) {
				$this->warning('No seller found');
			} else {
				$organization = new Organization($value);
				$filter = $queryParams['filter'] ?? null;
				if ($organization->type === 'Organization') {
					$this->addHeader([
						ThingComponentView::navbarMaster('Organization', 2),
						OrganizationComponentView::navbarItemOrganization($organization)
					]);
				}
				// NAVBAR
				$this->addHeader(
					OrderComponentView::navbarOrderMaster($organization)
				);

				// CONTENT MAIN
				$titlePage = match ($filter) {
					"expiredOrders" => _('Expired orders'),
					"ordersDue" => _('Orders due'),
					default => _('Orders'),
				};
				$this->addMain(
					"<h3>$titlePage</h3>"
				);

				$reactShell = SupportHttp::reactShell('order')->setDataset('seller', $organization->idthing);
				if ($filter) {
					$reactShell->setDataset('filter', $filter);
				}
				$this->addMain(
					$reactShell->ready()
				);
			}
		}
	}

	public function edit(array $data = null): void
	{
		if ($data['status'] === false) {
			$this->warning($data['message']);
		} elseif (!isset($data['data'][0])) {
			$this->warning('No order found');
		} else {
			$value = $data['data'][0];
			$order = new Order($value);
			$seller = $order->seller;

			// NAVBAR
			if ($seller->type === 'Organization') {
				$this->addHeader([
					ThingComponentView::navbarMaster('Organization', 2),
					OrganizationComponentView::navbarItemOrganization($seller),
					OrderComponentView::navbarOrderMaster($seller),
					OrderComponentView::navbarOrder($order)
				]);
			}

			// FORM
			$this->addMain([
				SupportHttp::box()->simpleBox(
					OrderComponentView::formOrder('update', $order),
					_('Edit order')
				),
				SupportHttp::reactShell('order')->setDataset('idorder', $order->id)->ready(),
			]);
		}
	}

	public function new(array $data = null): void
	{
		if ($data['status'] === false) {
			$this->warning($data['message']);
		} elseif (!isset($data['data'][0])) {
			$this->warning('No order found');
		} else {
			$value = $data['data'][0];
			$seller = new Organization($value);

			$order = new Order(['seller' => $seller]);
			//$order->seller = $seller;

			if ($seller->type === 'Organization') {
				$this->addHeader([
					ThingComponentView::navbarMaster('Organization', 2),
					OrganizationComponentView::navbarItemOrganization($seller),
					OrderComponentView::navbarOrderMaster($seller),
				]);
			}
			// FORM
			$this->addMain([
				SupportHttp::box()->simpleBox(
					OrderComponentView::formOrder('create', $order),
					_('New order')
				)
			]);
		}
	}
}
