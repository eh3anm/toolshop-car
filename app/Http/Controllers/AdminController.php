<?php

namespace App\Http\Controllers;

use App\Models\Admin;
use App\Models\Ban;
use App\Models\User;
use App\Rules\IranianNationalCode;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;

class AdminController extends Controller
{
    private function ensureAdmin(): Admin
    {
        $user = Auth::user();
        abort_unless($user && $user->role === 'admin' && $user->admin, 403);

        return $user->admin;
    }

    public function become_admin_form(User $user)
    {
        abort_unless(Auth::id() === $user->id && Auth::user()?->role === 'admin', 403);

        return view('become-admin-form', ['user' => $user]);
    }

    public function become_admin(Request $request, User $user)
    {
        abort_unless(Auth::id() === $user->id && Auth::user()?->role === 'admin', 403);

        $validated = $request->validate([
            'national_code' => ['required', Rule::unique('admins', 'national_code'), new IranianNationalCode()],
            'information' => ['required', 'string', 'max:500'],
            'age' => ['required', 'integer', 'min:18', 'max:120'],
        ]);

        Admin::updateOrCreate(
            ['user_id' => $user->id],
            $validated
        );

        return redirect('/')->with('success', 'اطلاعات تکمیلی ادمین با موفقیت ثبت شد.');
    }

    public function admin_information_form(Admin $admin)
    {
        $currentAdmin = $this->ensureAdmin();
        abort_unless($currentAdmin->id === $admin->id, 403);

        return view('admin-information-form', ['admin' => $admin]);
    }

    public function change_admin_information(Request $request, Admin $admin)
    {
        $currentAdmin = $this->ensureAdmin();
        abort_unless($currentAdmin->id === $admin->id, 403);

        $validated = $request->validate([
            'information' => ['sometimes', 'string', 'max:500'],
        ]);

        $admin->update($validated);

        return redirect('/')->with('success', 'اطلاعات ادمین با موفقیت بروزرسانی شد.');
    }

    public function ban_user(User $user)
    {
        $admin = $this->ensureAdmin();
        abort_if($user->id === Auth::id(), 403);

        Ban::firstOrCreate(
            ['user_id' => $user->id],
            [
                'admin_id' => $admin->id,
                'email' => $user->email,
            ]
        );

        return back()->with('success', 'کاربر با موفقیت مسدود شد.');
    }

    public function unban_user(User $user)
    {
        $this->ensureAdmin();
        DB::table('bans')->where('user_id', $user->id)->delete();

        return back()->with('success', 'مسدودیت کاربر با موفقیت رفع شد.');
    }

    public function ban_list()
    {
        $this->ensureAdmin();
        $banList = Ban::latest()->paginate(10);

        return view('ban-list', ['bans' => $banList]);
    }
}
