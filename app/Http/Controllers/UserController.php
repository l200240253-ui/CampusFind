<?php

namespace App\Http\Controllers;

use App\Models\Activity;
use App\Models\Claim;
use App\Models\User;
use App\Support\AccountRules;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class UserController extends Controller
{
    public function index(Request $request)
    {
        $request->validate(['q' => 'nullable|string|max:100']);
        $term = '%'.$request->q.'%';
        $users = User::where('name', 'like', $term)->orWhere('nim', 'like', $term)->orWhere('email', 'like', $term)
            ->orderBy('name')->paginate(15)->withQueryString();

        return view('admin.users', compact('users'));
    }

    public function form(?User $user = null)
    {
        return view('admin.user', ['account' => $user ?? new User]);
    }

    public function save(Request $request, ?User $user = null)
    {
        $data = $request->validate(AccountRules::rules($user, $request->role === 'mahasiswa') + ['role' => 'required|in:admin,mahasiswa']);
        $account = $user ?? new User;
        if ($account->id === auth()->id() && $data['role'] !== 'admin') {
            return back()->withErrors(['role' => 'Kamu tidak bisa menurunkan peran akun yang sedang digunakan.']);
        }
        if (empty($data['password'])) {
            unset($data['password']);
        }
        $account->role = $data['role'];
        unset($data['role']);
        $account->fill($data);
        if ($account->exists && $account->isDirty(['role', 'password', 'email'])) {
            $account->setRememberToken(Str::random(60));
            if (config('session.driver') === 'database') {
                DB::table('sessions')->where('user_id', $account->id)->where('id', '!=', session()->getId())->delete();
            }
        }
        $account->save();
        Activity::record(($user ? 'Mengubah' : 'Membuat').' akun · '.$account->name);

        return to_route('users.index')->with('success', 'Data pengguna disimpan.');
    }

    public function destroy(User $user)
    {
        if ($user->id === auth()->id() || $user->lostReports()->exists() || $user->foundItems()->exists() || $user->claims()->exists() || $user->hasMany(Claim::class, 'reviewer_id')->exists()) {
            return back()->withErrors(['user' => 'Akun sendiri atau akun yang terkait laporan dan klaim tidak bisa dihapus.']);
        }
        $user->delete();
        Activity::record('Menghapus akun · '.$user->name);

        return to_route('users.index')->with('success','Akun dihapus.');
    }
}
