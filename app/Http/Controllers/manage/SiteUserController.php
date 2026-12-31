<?php

namespace App\Http\Controllers\manage;

use App\Http\Controllers\Controller;
use App\Models\SiteUser;
use Illuminate\Http\Request;

class SiteUserController extends Controller
{
    public function index(Request $request)
    {
        $query = SiteUser::query();

        if ($request->filled('q')) {
            $query->where(function ($q) use ($request) {
                $q->where('username', 'like', '%' . $request->q . '%')
                    ->orWhere('email', 'like', '%' . $request->q . '%');
            });
        }

        $siteUsers = $query->latest('id')->paginate(15)->appends($request->query());

        return view('manage.site-users.index', compact('siteUsers'));
    }

    public function destroy(SiteUser $siteUser)
    {
        $siteUser->delete();

        return redirect()->route('site-users.index')->with('success', 'کاربر حذف شد.');
    }
}
