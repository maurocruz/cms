<?php
namespace Plinct\Cms\Http\View\Modules\Thing\Intangible\Order;

use Plinct\Cms\Domain\Entities\Intangible\Order;
use Plinct\Cms\Domain\Entities\Organization\Organization;
use Plinct\Cms\Http\Support\SupportHttp;
use Plinct\Cms\Http\View\Modules\Thing\ThingComponentView;

class OrderComponentView extends ThingComponentView
{
	public static function navbarOrder(Order $order = null): array
	{
		return SupportHttp::navbar()
			->type('order')
			->title($order->customer->name)
			->level(3)
			->newTab("/admin/order/edit/$order->id", SupportHttp::icons()->home())
			->ready();
	}

	public static function navbarOrderMaster(Organization $organization): array
	{
		return SupportHttp::navbar()
			->type('order')
			->title(_('Orders'))
			->level(4)
			->newTab("/admin/order?seller=$organization->idthing", SupportHttp::icons()->home())
			->newTab("/admin/order?seller=$organization->idthing", SupportHttp::icons()->plus())
			->newTab("/admin/invoice?seller=$organization->idthing&provider=$organization->idthing", _("Invoice"))
			->newTab("/admin/order?seller=$organization->idthing&filter=expiredOrders", _("Expired orders"))
			->newTab("/admin/order?seller=$organization->idthing&filter=ordersDue", _("Orders due"))
			->search(['searchby'=>'customerName', 'properties'=> 'customer'])
			->ready();
	}

	public static function formOrder(string $case = 'create', Order $order = null): array
	{
		$form = parent::form('order', $case);
		$form->addMandatories(['seller','customer','orderDate','orderStatus','paymentDueDate']);
		if ($case === 'update' && $order->id != '') {
			$form->input('idorder', $order->id, 'hidden');
		}
		// SELLER
		if ($case === 'create') {
			$form->chooseType(_("Seller"), "seller", "organization,person", $order->seller->idthing);
		} else {
			$form->fieldsetWithInput('seller',$order->seller->name,_('Seller'),'text',null,['disabled'=>'disabled']);
			$form->input('seller', $order->seller->idthing, 'hidden');
		}
		// CUSTOMER
		if ($case === 'create') {
			$form->chooseType(_("Customer"), "customer", "localBusiness,organization,person", $order->customer->idthing ?? '');
		} else {
			$form->fieldsetWithInput('customer',$order->customer->name,_('Customer'),'text',null,['disabled'=>'disabled']);
			$form->input('customer', $order->customer->idthing ?? '', 'hidden');
		}
		// ORDER DATE
		$form->fieldsetWithInput("orderDate", isset($order->orderDate) ? substr($order->orderDate,0,10) : date("Y-m-d"), _("Order date"), "date");
		// ORDER STATUS
		$form->fieldsetWithSelect("orderStatus", $order->orderStatus, [
			"OrderProcessing" => _("In processing"),
			"OrderInTransit" => _("In transit"),
			"OrderDelivered" => _("Delivered or performed"),
			"OrderPickupAvailable" => _("Pickup available"),
			"OrderSuspended" => _("Suspended"),
			"OrderCancelled" => _("Cancelled"),
			"OrderProblem" => _("With problem"),
			"OrderReturned" => _("Returned")
		],_("Order status"));
		// PAYMENT DUE DATE
		$form->fieldsetWithInput("paymentDueDate", isset($order->paymentDueDate) ? substr($order->paymentDueDate,0,10) : null, _("Payment due date"), "date");
		// DISCOUNT
		$form->fieldsetWithInput("discount", $order->discount, _("Discount"));
		// TAGS
		$form->fieldsetWithInput("tags", $order->tags, _("Tags"));
		// SUBMIT
		$form->submitButtonSend();
		if ($case == "update") $form->submitButtonDelete("/admin/order/delete");

		return $form->ready();
	}
}
