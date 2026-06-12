<?php
namespace Plinct\Cms\Http\View\Modules\Thing\Intangible\Order;

use Plinct\Cms\Domain\Entities\Intangible\Order;
use Plinct\Cms\Domain\Entities\Organization\Organization;
use Plinct\Cms\Http\View\Modules\Thing\ThingComponentView;

class OrderComponentView extends ThingComponentView
{
	public static function navbarOrderMaster(Organization $organization): array
	{
		return parent::navbarMaster('Order', 4, [
			"/admin/invoice?provider=$organization->idthing" => _('Invoice'),
			"/admin/order?seller=$organization->idthing&filter=expiredOrders" => _('Expired orders'),
			"/admin/order?seller=$organization->idthing&filter=ordersDue" => _("Orders due")
		], "?seller=$organization->idthing");
	}

	public static function formOrder(string $case = 'create', Order $order = null): array
	{
		$form = parent::form('order', $case);
		$form->addMandatories(['seller','customer','orderDate','orderStatus','paymentDueDate']);
		if ($order) {
			$form->input('idorder', $order->id, 'hidden');
		}
		// SELLER
		if ($case == 'create') {
			$form->chooseType(_("Seller"), "seller", "organization,person", $order->seller->name);
		} else {
			$form->fieldsetWithInput('seller',$order->seller->name,_('Seller'),'text',null,['disabled'=>'disabled']);
		}
		// CUSTOMER
		$form->chooseType(_("Customer"), "customer", "localBusiness,organization,person", $order->customer);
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
		if ($case == "edit") $form->submitButtonDelete("/admin/order/delete");

		return $form->ready();
	}
}
