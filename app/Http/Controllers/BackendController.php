<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Contact;
use App\Models\GeneralSetting;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Product;
use DB;
use Dom\Element;
use File;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Session;
use Mockery\Undefined;
use PhpParser\Node\Expr\Print_;
class BackendController extends Controller
{
    public function dashboard()
    {
        $categories_count = Category::count();
        $products_count = Product::count();
        $featured_products_count = Product::where('isFeatured', 1)->count();
        $new_orders_count = Order::where('status', 'new')->count();

        $order_items_summary = OrderItem::join('orders', 'order_items.order_id', '=', 'orders.id')
            ->join('products', 'order_items.product_id', '=', 'products.id')
            ->select(
                'products.name as product_name',
                'order_items.price',
                DB::raw('SUM(order_items.quantity) as total_qty'),
                DB::raw('SUM(order_items.quantity * order_items.price) as total_amount')
            )
            ->where('orders.status', 'new')
            ->groupBy('products.name', 'order_items.price')
            ->orderByDesc(DB::raw('SUM(order_items.quantity)'))
            ->paginate(10);

        return view('backend.index', [
            'categories_count' => $categories_count,
            'products_count' => $products_count,
            'featured_products_count' => $featured_products_count,
            'new_orders_count' => $new_orders_count,
            'order_items_summary' => $order_items_summary
        ]);
    } // End Method

    public function category()
    {
        $data = Category::latest()->paginate(10);
        return view('backend.categories.index', ['data' => $data]);
    } // End Method
    public function add_category()
    {
        return view('backend.categories.add');
    } // End Method
    public function add_category_store(Request $request)
    {
        if ($request->isMethod('post')) {

            $check = Category::where('name', $request->name)->first();

            if ($check) {
                return response()->json(['data' => 0]);
            } else {
                $c = Category::create([
                    "name" => $request->name,
                ]);

                if ($request->has('order')) {
                    $c->order = $request->order;
                    $c->save();
                }

                if ($request->hasFile('image')) {
                    $file = $request->file('image');
                    $name = $c->id . '.' . $file->extension();
                    $c->image = $name;
                    $c->save();

                    $file->move(public_path('categories'), $name);
                }
                return response()->json(['data' => 1]);
            }
        } else {
            return redirect()->route('home');
        }
    } // End Method

    public function category_edit(string $id)
    {
        $category = Category::findOrFail($id);

        return view('backend.categories.edit', ['category' => $category]);
    } // End Method

    public function category_update(string $id, Request $request)
    {

        $c = Category::find($id);

        $c->name = $request->name;
        $c->save();

        if ($request->has('order')) {
            $c->order = $request->order;
            $c->save();
        }

        if ($request->hasFile('image')) {

            if ($c->image && File::exists(public_path('categories/' . $c->image))) {
                File::delete(public_path('products/' . $c->image));
            }

            $file = $request->file('image');
            $name = $c->id . '.' . $file->extension();
            $c->image = $name;
            $c->save();

            $file->move(public_path('categories'), $name);
        }

        return response()->json(['data' => 1]);
    } // End Method

    public function category_delete(string $id)
    {
        Category::findOrFail($id)->delete();

        return response()->json([
            'message' => 'Category deleted successfully'
        ]);

    } // End Method

    public function products()
    {
        $products = Product::latest()->paginate(10);
        return view('backend.products.index', ['products' => $products]);
    } // End Method

    public function products_add()
    {
        return view('backend.products.add');
    } // End Method

    public function products_store(Request $request)
    {
        $p = Product::where('name', $request->name)->where('category_id', $request->category_id)->first();

        if ($p) {

            return response()->json([
                'status' => false,
                'msg' => 'Product Exist'
            ]);

        } else {
            $p = Product::create([
                'category_id' => $request->category_id,
                'name' => $request->name,
                'new_price' => $request->new_price
            ]);

            if ($request->has('old_price')) {
                $p->old_price = $request->old_price;
                $p->save();
            }

            if ($request->has('description')) {
                $p->description = $request->description;
                $p->save();
            }

            if ($request->hasFile('image')) {
                $file = $request->file('image');
                $name = $p->id . '.' . $file->extension();
                $p->image = $name;
                $p->save();

                $file->move(public_path('products'), $name);
            }

            if ($request->has('isFeatured')) {
                $p->isFeatured = $request->isFeatured;
                $p->save();
            }

            return response()->json([
                'status' => true,
                'msg' => 'Product Added Successfully'
            ]);
        }
    } // End Method

    public function products_edit(string $id)
    {
        $product = Product::find($id);
        return view('backend.products.edit', ['product' => $product]);
    } // End Method

    public function products_update(Request $request, string $id)
    {
        $p = Product::find($id);

        $p->name = $request->name;
        $p->category_id = $request->category_id;
        $p->new_price = $request->new_price;
        $p->save();

        if ($request->has('old_price')) {
            $p->old_price = $request->old_price;
            $p->save();
        }

        if ($request->has('description')) {
            $p->description = $request->description;
            $p->save();
        }

        if ($request->hasFile('image')) {

            if ($p->image && File::exists(public_path('products/' . $p->image))) {
                File::delete(public_path('products/' . $p->image));
            }

            $file = $request->file('image');
            $name = $p->id . '.' . $file->extension();
            $p->image = $name;
            $p->save();

            $file->move(public_path('products'), $name);
        }

        return response()->json([
            'status' => true,
            'msg' => 'Product Updated Successfully'
        ]);

    } // End Method

    public function products_delete(string $id)
    {

        $p = Product::find($id);

        if ($p->image && File::exists(public_path('products/' . $p->image))) {
            File::delete(public_path('products/' . $p->image));
        }

        $p->delete();
        return response()->json([
            'message' => 'Product deleted successfully'
        ]);

    } // End Method

    public function featured_products_add()
    {
        return view('backend.featured_products.add');
    } // End Method

    public function featured_products()
    {
        $products = Product::where('isFeatured', 1)->latest()->paginate(10);
        return view('backend.featured_products.index', ['products' => $products]);
    } // End Method

    public function featured_products_edit(string $id)
    {
        $product = Product::find($id);
        return view('backend.featured_products.edit', ['product' => $product]);
    } // End Method

    public function admin_profile()
    {
        return view('backend.profile');
    } // End Method

    public function admin_profile_update(Request $request, string $id)
    {
        $request->validate([
            'name' => 'required|string|min:3|max:255',
            'email' => 'required|email|unique:users,email,' . auth()->id(),
            'password' => 'required|min:8',
        ], [
            'name.required' => 'Name required',
            'email.required' => 'Email required',
            'email.email' => 'Email not valid',
            'email.unique' => 'Email already exists',
            'password.required' => 'Password required',
            'password.min' => 'Password min 8 chars',
        ]);

        $user = Auth::user();
        $user->update([
            'name' => $request->name,
            'email' => $request->email,
            'password' => bcrypt($request->password),
        ]);

        return response()->json([
            'status' => true,
        ]);
    } // End Method

    public function general_settings()
    {
        $data = GeneralSetting::first();
        return view('backend.settings.general.index', ['data' => $data]);
    } // End Method

    public function general_settings_edit(string $id)
    {
        $data = GeneralSetting::find($id);
        return view('backend.settings.general.edit', ['data' => $data]);
    } // End Method

    public function general_settings_update(Request $request, string $id)
    {
        $data = GeneralSetting::findOrFail($id);

        $fields = ['name' => 'site_name', 'email' => 'site_email', 'phone' => 'site_phone', 'address' => 'site_address'];

        foreach ($fields as $input => $column) {
            if ($request->has($input)) {
                $data->$column = $request->$input;
            }
        }
        if ($request->hasFile('logo')) {

            if ($data->site_logo && File::exists(public_path('settings/general-settings/' . $data->site_logo))) {
                File::delete(public_path('settings/general-settings/' . $data->site_logo));
            }

            $file = $request->file('logo');
            $name = $data->id . '.' . $file->extension();
            $data->site_logo = $name;

            $file->move(public_path('settings/general-settings'), $name);
        }
        $data->save();
        return response()->json([
            'status' => true,
            'message' => 'General Settings Updated Successfully'
        ]);
    } // End Method

    public function contact_view()
    {
        $contacts = Contact::latest()->paginate(10);
        return view('backend.contact-view', ['contacts' => $contacts]);
    } // End Method

    public function contact_delete(string $id)
    {
        Contact::findOrFail($id)->delete();

        return response()->json([
            'status' => true,
            'message' => 'Message deleted successfully'
        ]);

    } // End Method

    public function admin_logout()
    {
        Auth::logout();
        Session::flush();
        return redirect()->route('home');
    } // End Method
}

