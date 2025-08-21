<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Models\OrderItem;
use App\Models\Product;
use App\Models\order;
use App\Models\address;
use Auth;
use Razorpay\Api\Api;
use Session;
use Exception;



use Illuminate\Http\Request;

class OrderController extends Controller
{

    public function manageCarts()
    {
        $data['carts'] = Order::orderBy("id", "desc")->paginate(10);

        return view("admin.manageCart", $data);
    }
    public function addToCart(Request $request, $id)
    {

        $product = Product::find($id);

        $user = Auth::user();

        if ($product) {
            $order = Order::where([["status", false], ["user_id", $user->id]])->first();
            if ($order) {
                $orderItem = OrderItem::where("status", false)->where("product_id", $id)->first();
                if ($orderItem) {
                    //if orderitem already in a cart

                    $orderItem->qty += 1;
                    $orderItem->save();
                } else {
                    $oi = new OrderItem();
                    $oi->status = false;
                    $oi->product_id = $id;
                    $oi->order_id = $order->id;
                    $oi->save();
                }
            } else {
                // if order not exit in a cart

                $o = new Order();
                $o->user_id = $user->id;
                $o->status = false;
                $o->save();
            }
            //need to cange with cart  check
            return redirect()->route('cart')->with('success', 'product added or update successfully');
        } else {
            return redirect()->route('home.index')->with("error", "product Not found");
        }
    }

    public function removeFromCart(Request $request, $id)
    {

        $product = Product::find($id);

        $user = Auth::user();

        if ($product) {
            $order = Order::where([["status", false], ["user_id", $user->id]])->first();
            if ($order) {
                $orderItem = OrderItem::where("status", false)->where("product_id", $id)->first();
                if ($orderItem) {
                    //if orderitem already in a cart

                    if ($orderItem->qty > 1) {
                        $orderItem->qty -= 1;
                        $orderItem->save();


                    } else {
                        $orderItem->delete();
                    }


                }

            }
            //need to cange with cart  check
            return redirect()->route('cart')->with('success', 'product update successfully');
        } else {
            return redirect()->route('home.index')->with("error", "product Not found");
        }
    }

    public function cart()
    {
        $data['order'] = Order::where([["user_id", Auth::id()], ["status", false]])->first();
        return view("home.cart", $data);
    }

    public function checkout(Request $req)
    {
        $total_price = 0;
        $total_discount_price = 0;

        // User ke saved addresses
        $addresses = Address::where("user_id", Auth::id())->get();

        // Current cart order
        $order = Order::where([
            ['user_id', Auth::id()],
            ['status', false]
        ])->with('orderItem.product')->first();

        // Agar order hai to net payable calculate karo
        if ($order) {
            foreach ($order->orderItem as $item) {
                $total_price += ($item->product->price * $item->qty);
                $total_discount_price += ($item->product->discount_price * $item->qty);
            }

            $gst = $total_discount_price * 0.18;
            $net_payable = $total_discount_price + $gst;
            $delivery_charge = ($net_payable <= 500) ? 50 : 0;
            $net_payable += $delivery_charge;
        } else {
            $net_payable = 0;

        }



        // Agar POST request aayi hai to address save karo
        if ($req->isMethod("post")) {
            $validated = $req->validate([
                "fullname" => "required",
                "street_name" => "required",
                "landmark" => "required",
                "area" => "required",
                "pincode" => "required",
                "city" => "required",
                "state" => "required",
                "type" => "required",
            ]);

            $validated['user_id'] = Auth::id();
            Address::create($validated);

            return redirect()->back()->with('success', 'Address inserted successfully');
        }

        // View ko dono variable bhejo
        return view('home.checkout', compact('addresses', 'net_payable'));
    }

    // payment gateay

    public function createOrder(Request $request)
    {
        $api = new Api(env('RAZORPAY_KEY'), env('RAZORPAY_SECRET'));

        // Order create
        $order = $api->order->create([
            'receipt' => 'order_rcptid_11',
            'amount' => $request->amount * 100, // paise me
            'currency' => 'INR'
        ]);

        return view('home.razorpay', [
            'orderId' => $order['id'],
            'amount' => $request->amount * 100,
            'key' => env('RAZORPAY_KEY')
        ]);
    }

    public function paymentSuccess(Request $request)
    {
        // yaha tum DB update karoge order ko "paid" status ke sath
        return "Payment Successful! 🎉";
    }
}









