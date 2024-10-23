<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Yajra\DataTables\Facades\DataTables;

class CouponController extends Controller
{

    public function __construct()
    {
        $this->middleware('role:full', [
            'only' => [
                'destroy',
                'store'
            ]
        ]);
    }
    public function index(Request $request)
    {
        if ($request->ajax()) {
            $stripe = new \Stripe\StripeClient(env("STRIPE_SECRET_KEY"));
            $coupons = $stripe->coupons->all()->data;
            $coupons = array_filter($coupons, function ($coupon) {
                return !empty($coupon->percent_off);
            });
            return DataTables::of($coupons)
                ->editColumn('id', function ($e) {
                    return $e->id;
                })
                ->editColumn('percent_off', function ($e) {
                    return $e->percent_off;
                })
                ->editColumn('max_redemptions', function ($e) {
                    return $e->max_redemptions;
                })
                ->editColumn('times_redeemed', function ($e) {
                    return $e->times_redeemed;
                })
                ->editColumn('redeem_by', function ($e) {
                    return Carbon::parse($e->redeem_by)->diffForHumans();
                })
                ->editColumn('valid', function ($e) {
                    return $e->valid ? "Valid" : "Invalid";
                })
                ->addColumn('delete', function ($a) {
                    return "<button id='deleteCoupon' code='" . $a->id . "' class='btn btn-danger rounded-pill shadow-sm'>Delete</button>";
                })
                ->rawColumns(['delete'])
                ->make(true);
        }
        return view('Admin.Coupons.index');
    }

    public function destroy(Request $request)
    {
        $stripe = new \Stripe\StripeClient(env("STRIPE_SECRET_KEY"));
        $stripe->coupons->delete($request->get('code'));
        return response()->json(['code' => $request->get('code')]);
    }

    public function store(Request $request)
    {
        $stripe = new \Stripe\StripeClient(env("STRIPE_SECRET_KEY"));
        $coupons = $stripe->coupons->all()->data;
        foreach ($coupons as $coupon) {
            if ($coupon->id === $request->id) {
                return redirect()->back()->withErrors(['id' => 'Coupon code already exist.']);
            }
        }

        $request->validate([
            'id' => 'required',
            'percent' => 'min:1|max:100|required',
            'redeem_by' => "required|date",
            'max_redemption' => 'integer|min:1|required'
        ]);

        if (Carbon::parse($request->redeem_by)->unix() < Carbon::now()->unix()) {
            return redirect()->back()->withErrors(['redeem_by' => 'Redeem by date cannot be in the past.']);
        }

        $coupon = $stripe->coupons->create([
            'id' => $request->id,
            'max_redemptions' => $request->max_redemption,
            'percent_off' => $request->percent,
            'currency' => 'usd',
            'duration' => 'once',
            'redeem_by' => Carbon::parse($request->redeem_by)->unix(),
        ]);

        return redirect()->route('admin.coupon.index')->with('create', 'Coupon');
    }
}
