<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\Rule;
use Carbon\Carbon;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Address;
use App\Models\OrderTrackingHistory;
use App\Models\UserNotification;

class UserController extends Controller
{
    public function index()
    {
        return view('user.index');
    }

    public function orders()
    {
        $user_id = Auth::user()->User_ID;
        $orders = Order::where('User_ID', $user_id)->orderBy('created_at', 'DESC')->paginate(10);
        $ordered_orders = Order::where('User_ID', $user_id)->where('order_status', 'ordered')->orderBy('created_at', 'DESC')->get();
        $delivered_orders = Order::where('User_ID', $user_id)->where('order_status', 'delivered')->orderBy('created_at', 'DESC')->get();
        $canceled_orders = Order::where('User_ID', $user_id)->where('order_status', 'canceled')->orderBy('created_at', 'DESC')->get();

        return view('user.orders', compact('orders', 'ordered_orders', 'delivered_orders', 'canceled_orders'));
    }

    public function order_details($order_id)
    {
        $order = Order::where('User_ID', Auth::user()->User_ID)->where('Order_ID', $order_id)->first();
        if(!$order) {
            return redirect()->route('user.orders');
        }

        $orderItems = OrderItem::where('Order_ID', $order_id)->orderBy('Order_Item_ID')->paginate(12);
        $trackingHistories = OrderTrackingHistory::where('Order_ID', $order_id)
            ->orderBy('created_at', 'DESC')
            ->get();
        $address = Address::where('User_ID', $order->User_ID)->where('Address_ID', $order->Address_ID ?? 0)->first();
        if(!$address) {
             $address = Address::where('User_ID', Auth::user()->User_ID)->orderBy('Address_ID', 'DESC')->first();
        }

        return view('user.order-details', compact('order', 'orderItems', 'address', 'trackingHistories'));
    }

    public function order_cancel(Request $request)
    {
        $order = Order::find($request->order_id);
        if($order && $order->User_ID == Auth::user()->User_ID) {
            $order->order_status = 'canceled';
            $order->date_cancelled = Carbon::now();
            $order->payment_status = 'declined';
            $order->save();

            $orderItems = OrderItem::where('Order_ID', $order->Order_ID)->get();
            foreach ($orderItems as $item) {
                $product = \App\Models\Product::find($item->Product_ID);
                if ($product) {
                    $product->quantity += $item->quantity;
                    $product->save();
                }
            }

            OrderTrackingHistory::create([
                'Order_ID' => $order->Order_ID,
                'User_ID' => Auth::user()->User_ID,
                'status' => 'canceled',
                'title' => 'Order canceled',
                'message' => 'The order was canceled by the customer and stock was returned.',
            ]);

            return back()->with('success', 'Order has been canceled successfully!');
        }
        return back()->with('error', 'Operation failed.');
    }

    public function order_invoice($order_id)
    {
        $order = Order::where('User_ID', Auth::user()->User_ID)
            ->where('Order_ID', $order_id)
            ->firstOrFail();
        $orderItems = OrderItem::where('Order_ID', $order_id)->orderBy('Order_Item_ID')->get();
        $address = Address::where('User_ID', $order->User_ID)
            ->where('Address_ID', $order->Address_ID ?? 0)
            ->first();

        return view('user.invoice', compact('order', 'orderItems', 'address'));
    }

    public function payment_notifications()
    {
        $notifications = UserNotification::where('User_ID', Auth::user()->User_ID)
            ->where('type', 'payment_received')
            ->whereNull('read_at')
            ->orderBy('created_at', 'DESC')
            ->get();

        return response()->json([
            'notifications' => $notifications->map(fn ($notification) => [
                'id' => $notification->User_Notification_ID,
                'order_id' => $notification->Order_ID,
                'title' => $notification->title,
                'message' => $notification->message,
                'created_at' => $notification->created_at->format('M d Y h:i A'),
                'order_url' => route('user.order.details', $notification->Order_ID),
            ]),
        ]);
    }

    public function mark_payment_notifications_read(Request $request)
    {
        $ids = $request->input('ids', []);

        UserNotification::where('User_ID', Auth::user()->User_ID)
            ->whereIn('User_Notification_ID', $ids)
            ->update(['read_at' => Carbon::now()]);

        return response()->json(['success' => true]);
    }

    public function account_details()
    {
        $user = Auth::user();
        return view('user.account-details', compact('user'));
    }

    public function account_update(Request $request)
    {
        $phoneNumber = $this->normalizePhoneNumber($request->phone_number);
        $request->merge(['phone_number' => $phoneNumber]);

        $request->validate([
            'name'         => 'required|string|max:255',
            'username'     => 'required|string|alpha_dash|max:50|unique:users,username,' . Auth::user()->User_ID . ',User_ID',
            'phone_number' => [
                'required',
                'string',
                'max:15',
                Rule::unique('users', 'mobile')->ignore(Auth::user()->User_ID, 'User_ID'),
            ],
            'email'        => 'required|email|unique:users,email,' . Auth::user()->User_ID . ',User_ID',
            'password'     => ['nullable', 'string', 'min:6', 'regex:/^(?=.*[a-z])(?=.*[A-Z])(?=.*[^A-Za-z0-9]).+$/', 'confirmed']
        ], [
            'password.regex' => 'Password must contain at least one uppercase letter, one lowercase letter, and one symbol.'
        ]);

        $user = \App\Models\User::find(Auth::user()->User_ID);
        $user->name         = $request->name;
        $user->username     = $request->username;
        $user->phone_number = $request->phone_number;
        $user->mobile       = $request->phone_number;
        $user->email        = $request->email;

        if ($request->hasFile('image')) {
            if ($user->image && \Illuminate\Support\Facades\File::exists(public_path('uploads/profiles/' . $user->image))) {
                \Illuminate\Support\Facades\File::delete(public_path('uploads/profiles/' . $user->image));
            }
            $image = $request->file('image');
            $imageName = \Carbon\Carbon::now()->timestamp . '.' . $image->extension();
            $this->GenerateProfileImage($image, $imageName);
            $user->image = $imageName;
        }

        if($request->password) {
            $user->password = \Illuminate\Support\Facades\Hash::make($request->password);
        }
        $user->save();

        return back()->with('success', 'Account details updated successfully!');
    }

    private function normalizePhoneNumber(?string $phoneNumber): ?string
    {
        if (!$phoneNumber) {
            return $phoneNumber;
        }

        $phoneNumber = preg_replace('/[\s\-\(\)]/', '', trim($phoneNumber));

        if (str_starts_with($phoneNumber, '09')) {
            return '+63' . substr($phoneNumber, 1);
        }

        if (str_starts_with($phoneNumber, '639')) {
            return '+' . $phoneNumber;
        }

        return $phoneNumber;
    }

    public function addresses()
    {
        $addresses = Address::where('User_ID', Auth::user()->User_ID)->orderBy('Address_ID', 'DESC')->get();
        return view('user.addresses', compact('addresses'));
    }

    public function address_add()
    {
        return view('user.address-add');
    }

    public function address_store(Request $request)
    {
        $request->validate([
            'Zone_Street_HouseNumber' => 'required',
            'Barangay' => 'required',
            'City' => 'required',
            'Province' => 'required',
            'address_type' => 'required'
        ]);

        $address = new Address();
        $address->User_ID = Auth::user()->User_ID;
        $address->Zone_Street_HouseNumber = $request->Zone_Street_HouseNumber;
        $address->Barangay = $request->Barangay;
        $address->City = $request->City;
        $address->Province = $request->Province;
        $address->address_type = $request->address_type;
        $address->save();

        return redirect()->route('user.addresses')->with('success', 'Address added successfully!');
    }

    public function address_edit($id)
    {
        $address = Address::where('Address_ID', $id)
            ->where('User_ID', Auth::user()->User_ID)
            ->firstOrFail();

        return view('user.address-edit', compact('address'));
    }

    public function address_update(Request $request, $id)
    {
        $request->validate([
            'Zone_Street_HouseNumber' => 'required',
            'Barangay'               => 'required',
            'City'                   => 'required',
            'Province'               => 'required',
            'address_type'           => 'required',
        ]);

        $address = Address::where('Address_ID', $id)
            ->where('User_ID', Auth::user()->User_ID)
            ->firstOrFail();

        $address->Zone_Street_HouseNumber = $request->Zone_Street_HouseNumber;
        $address->Barangay                = $request->Barangay;
        $address->City                    = $request->City;
        $address->Province                = $request->Province;
        $address->address_type            = $request->address_type;
        $address->save();

        return redirect()->route('user.addresses')->with('success', 'Address updated successfully!');
    }

    public function address_delete($id)
    {
        $address = Address::where('Address_ID', $id)
            ->where('User_ID', Auth::user()->User_ID)
            ->first();

        if (!$address) {
            return back()->with('error', 'Address not found.');
        }

        $address->delete();
        return back()->with('success', 'Address deleted successfully!');
    }

    public function GenerateProfileImage($image, $imageName)
    {
        $destinationPath = public_path('uploads/profiles');

        if (!\Illuminate\Support\Facades\File::exists($destinationPath)) {
            \Illuminate\Support\Facades\File::makeDirectory($destinationPath, 0755, true);
        }

        $img = \Intervention\Image\Laravel\Facades\Image::read($image->path());
        $img->cover(124, 124, "top");
        $img->resize(124, 124, function ($constraint) {
            $constraint->aspectRatio();
        })->save($destinationPath . '/' . $imageName);
    }
}
