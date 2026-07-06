<?php

namespace App\Http\Controllers;
use App\Models\Cart;
use App\Models\Category;
use App\Models\Favorite;
use App\Models\Order;
use App\Models\Product;
use App\Models\ProductViewed;
use App\Models\User;
use Carbon\Carbon;
use DB;
use DeepCopy\Filter\KeepFilter;
use Dom\Element;
use Session;
use Spatie\Permission\Models\Role;
use Spatie\Permission\Models\Permission;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Mail;
use Illuminate\Mail\Mailables\Address;
use Illuminate\Mail\Mailables\Envelope;
use App\Mail\ForgotPassword;

class FrontendController extends Controller
{
    public function home()
    {
        $featured_products = Product::where('isFeatured', 1)->latest()->paginate(8);
        $first = Product::first();
        $week_deals = Product::latest()->paginate(3);
        $hot_sale_products = Product::where("old_price", "!=", null)->latest()->paginate(8);

        $views = ProductViewed::where('user_ip', request()->ip())
            ->orderBy('updated_at', 'desc')
            ->paginate(6);

        return view('Frontend.index', ['featured_products' => $featured_products, 'first' => $first, 'week_deals' => $week_deals, "hot_sale_products" => $hot_sale_products, 'views' => $views]);
    } // End Method

    public function contact_us()
    {
        return view('Frontend.contact-us');
    } // End Method

    public function products_by_category($id)
    {
        $products = Product::where('category_id', $id)->latest()->paginate(10);
        $category = Category::find($id);
        return view('Frontend.products_by_category', ['products' => $products, 'category' => $category]);
    } // End Method

    public function product_view($id)
    {
        $product = Product::find($id);

        ProductViewed::updateOrCreate(
            [
                'product_id' => $product->id,
                'user_ip' => request()->ip(),
            ]
        )->touch();

        return view('Frontend.products.view', ['product' => $product]);


    } // End Method

    public function super_deals()
    {
        $products = Product::whereNotNull('old_price')->latest()->paginate(10);
        return view('Frontend.super_deals', ['products' => $products]);
    } // End Method
    public function products_all()
    {
        $products = Product::latest()->paginate(10);
        return view('Frontend.products', ['products' => $products]);
    } // End Method

    public function search_products(Request $request)
    {
        $products = Product::where('name', 'like', $request->val . '%')->get();
        $r = "";
        $status = false;
        if ($products->count() > 0) {

            $status = true;

            foreach ($products as $p) {
                $r .= "<a tabindex='0' href='" . route('product.view', ['id' => $p->id]) . "'>" . $p->name . "</a>";
            }

        }

        return response()->json([
            'status' => $status,
            'msg' => $r
        ]);
    } // End Method

    public function cart_add(Request $request)
    {
        $productId = $request->product_id;
        $userId = Auth::id();

        // تحديد المفتاح حسب حالة المستخدم
        if ($userId) {
            $cartItem = Cart::where('user_id', $userId)
                ->where('product_id', $productId)
                ->first();
            // إذا موجود → زيادة quantity
            if ($cartItem) {
                $cartItem->quantity += 1;
                $cartItem->save();
            } else {
                // create جديد
                Cart::create([
                    'product_id' => $productId,
                    'quantity' => 1,
                    'user_id' => $userId,
                ]);
            }

            return response()->json([
                'message' => 'Product added to cart!',
            ]);
        } else {
            return response()->json([
                'redirect' => route('login')
            ]);
        }



    } // End Method

    public function cart_view()
    {
        $carts = Cart::where('user_id', Auth::id())->latest()->paginate(10);
        return view('Frontend.carts.view', ['carts' => $carts]);
    } // End Method

    public function cart_delete(Request $request, $id)
    {
        Cart::where('user_id', Auth::id())->where('product_id', $id)->delete();
        return response()->json(['success' => true]);
    } // End Method

    public function empty_cart()
    {
        $status = false;
        if (Cart::count() > 0) {
            Cart::truncate();
            $status = true;
        }
        return response()->json([
            'status' => $status,
            'message' => $status
                ? 'Cart has been emptied'
                : 'Cart is already empty',
            'icon' => $status
                ? 'success'
                : 'warning'
        ]);
    } // End Method

    public function favorite_add(Request $request)
    {
        Favorite::create([
            'product_id' => $request->product_id,
            'user_id' => Auth::id(),
        ]);
    } // End Method

    public function favorite_delete(string $id)
    {
        Favorite::where('user_id', Auth::id())->where('product_id', $id)->delete();
        return response()->json(['success' => true]);
    } // End Method

    public function wishlist_view()
    {
        $fav = Favorite::where('user_id', Auth::id())->latest()->paginate(10);
        return view('Frontend.wishlists.view', ['fav' => $fav]);
    } // End Method

    public function user_login(Request $request)
    {

        if ($request->isMethod('post')) {
            $check = $request->all();

            if (Auth::guard('web')->attempt(['email' => $check['email'], 'password' => $check['password']])) {

                $user = User::where('email', $check['email'])->first();

                if (Auth::user()->hasRole('admin')) {
                    Auth::login($user);
                    return response()->json(['data' => 1]);
                } else {
                    Auth::login($user);
                    return response()->json(['data' => 2]);
                }
            } else {
                return response()->json(['data' => 0]);
            }
        } else {
            return redirect()->route('home');
        }
    } // End Method

    function new_Account(Request $request)
    {
        if ($request->isMethod('post')) {

            $request->validate([
                'name' => 'required|string|min:3|max:255',
                'email' => 'required|email|unique:users,email',
                'password' => 'required|min:8',
                'password_confirmation' => 'required|same:password',
            ], [
                'name.required' => 'Name required',
                'email.required' => 'Email required',
                'email.email' => 'Email not valid',
                'email.unique' => 'Email already exists',
                'password.required' => 'Password required',
                'password.min' => 'Password min 8 chars',
                'password_confirmation.required' => 'Password confirmation is required',
                'password_confirmation.same' => 'Password confirmation does not match',
            ]);

            $user = User::create([
                'name' => $request->name,
                'email' => $request->email,
                'password' => Hash::make($request->password),
            ]);

            $user->assignRole('user');
            Auth::login($user);

            return response()->json(['data' => 1]);
        } else {
            return redirect()->route('home');
        }
    } // End Method

    public function user_forgot_password()
    {
        return view('auth.forgot-password');
    } // End Method

    public function user_reset_password(Request $request)
    {
        if ($request->isMethod('post')) {

            $check = User::where('email', $request->email)->first();

            if (isset($check)) {
                $link = route('user.update.password', ['id' => $check->id]);
                Mail::to($check->email)->send(new ForgotPassword($link));
            } else {
                return response()->json(['data' => 0]);
            }
        } else {
            return redirect()->route('home');
        }
    } // End Method

    public function user_update_password(string $id)
    {
        $user = User::findOrFail($id);// If not exist throw Exception[Page Not Found 404]
        return view('auth.update-password', ['id' => $id]);
    } // End Method

    public function user_updated_password(Request $request)
    {
        if (!$request->isMethod('post')) {
            return redirect()->route('home');
        }
        $request->validate([
            'password' => 'required|min:8',
            'password_confirmation' => 'required|same:password',
        ], [
            'password.required' => 'Password required',
            'password.min' => 'Password min 8 chars',
            'password_confirmation.required' => 'Password confirmation is required',
            'password_confirmation.same' => 'Password confirmation does not match',
        ]);

        $user = User::find($request->id);
        $user->update([
            'password' => Hash::make($request->password)
        ]);

        return response()->json(['data' => 1]);
    }// End Method

    public function error_403()
    {
        if (Auth::check()) {
            if (Auth::user()->hasRole('admin')) {
                return redirect()->route('dashboard');
            } else if (Auth::user()->hasRole('user')) {
                return redirect()->route('home');
            }
        } else {
            return redirect()->route('home');
        }
    } // End Method

    public function error_404()
    {
        if (Auth::check()) {
            if (Auth::user()->hasRole('admin')) {
                return redirect()->route('dashboard');
            } else if (Auth::user()->hasRole('user')) {
                return redirect()->route('home');
            }
        } else {
            return redirect()->route('home');
        }
    } // End Method

    public function user_logout()
    {
        Auth::logout();
        Session::flush();
        return redirect()->route('home');
    } // End Method


}
