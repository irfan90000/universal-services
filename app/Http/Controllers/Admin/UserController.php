<?php

namespace App\Http\Controllers\Admin;

use Inertia\Inertia;
use App\Models\User;
use Illuminate\Http\Request;
use Laravel\Fortify\Fortify;
use App\Services\Traits\Sort;
use App\Services\Traits\Filter;
use App\Services\Traits\Search;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;
use App\Notifications\PasswordCreate;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Redirect;
use App\Actions\Fortify\PasswordValidationRules;

class UserController extends Controller
{
    use Sort;
    use Filter;
    use Search;
    use PasswordValidationRules;

    /**
     * Display a listing of the resource.
     *
     * @return \Inertia\Response
     */
    public function index(Request $request)
    {
        $users = User::query();
//        $USER
        $users = $this->search($users, ['id', 'name', 'email', 'created_at']);

        if ($request->has('direction')) {
            $columns = $this->sortables($request);
            $users = $this->sort($users, $columns, $request->get('direction'));
        } else {
            $users = $users->orderBy('name', 'asc');
        }

        $users = $users->orderBy('name', 'asc')->paginate(100);
        $params = $request->all();

        return Inertia::render('Users/Index', [
            'users' => $users->withQueryString(),
            'params' => $params
        ]);
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Inertia\Response
     */
    public function create()
    {
        return Inertia::render('Users/Create');
    }

    /**
     * @param Request $request
     * @return \Illuminate\Http\RedirectResponse
     * @throws \Illuminate\Validation\ValidationException
     */
    public function store(Request $request)
    {
        $this->validate($request, [
            'name' => ['required'],
            'email' => ['required', 'unique:users', 'email'],
            'profile_photo_path' => ['nullable', 'image', 'max:2048'],
        ]);
        $data = $request->all();
        $data['password'] = rand();
        $user = new User($data);

        if ($request->file('profile_photo_path')) {

            $user['profile_photo_path'] = 'storage/' . $request->file('profile_photo_path')->store('images', 'public');
        }
        $user->save();
        $user->notify(new PasswordCreate());

        return Redirect::route('users.index')->with('success', 'User created successfully.');
    }

    /**
     * Display the specified resource.
     *
     * @param int $id
     * @return \Illuminate\Http\Response
     */
    public function show($id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param int $id
     * @return \Inertia\Response
     */
    public function edit($id)
    {
        $user = User::find($id);

        return Inertia::render('Users/Create', [
            'edited_user' => $user

        ]);
    }

    /**
     * @param Request $request
     * @param $id
     * @return \Illuminate\Http\RedirectResponse
     * @throws \Illuminate\Validation\ValidationException
     */
    public function update(Request $request, User $user)
    {
        $this->validate($request, [
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'unique:users,email,' . $user->id],
            'profile_photo_path' => ['nullable', 'image', 'max:2048'],
        ]);

        $data = $request->all();

        if ($request->get('password') || $request->get('current_password') || $request->get('password_confirmation')) {
            $this->validate($request, [
                'current_password' => ['required', 'password', 'different:password'],
                'password' => $this->passwordRules(),
            ]);
            $data['password'] = Hash::make($data['password']);
        } else {
            $data['password'] = Auth::user()->getAuthPassword();
        }
        unset($data['_method']);
        unset($data['current_password']);
        unset($data['password_confirmation']);
        unset($data['profile_photo_url']);

        if ($request->file('profile_photo_path')) {
            $data['profile_photo_path'] = 'storage/' . $request->file('profile_photo_path')->store('images', 'public');
        }

        $user->update($data);

        return redirect::route('users.index')->with('success', 'User updated successfully.');
    }

    /**
     * @param User $user
     * @return \Illuminate\Http\RedirectResponse
     * @throws \Exception
     */
    public function destroy(User $user)
    {
        $user->delete();

        return Redirect::route('users.index')->with('success', 'User deleted successfully.');
    }

    /**]
     * @return \Illuminate\Contracts\Foundation\Application|\Illuminate\Contracts\View\Factory|\Illuminate\Contracts\View\View
     */
    public function createPassword()
    {
        abort_if(request('expires') <= now()->timestamp, 404);

        if (request()->hasValidSignature()) {
            $user = User::where('id', request('user'))->first();
            return view('auth.create-password', compact('user'));

        } else {
            abort(401);
        }

    }

    /**
     * @param Request $request
     * @return \Illuminate\Http\RedirectResponse
     * @throws \Illuminate\Validation\ValidationException
     */
    public function updatePassword(Request $request)
    {

        $this->validate($request, [
            'password' => $this->passwordRules(),
            'name' => ['required', 'string', 'max:255'],
            'email' => ['email']
        ]);
        $pass = Hash::make($request->password);
        $data = array(
            'name' => $request->name,
            'email' => $request->email,
            'password' => $pass,
        );
        User::where('email', $request->email)->update($data);

        return Redirect::route('login')->with('success', 'Password created cuccessfully.');
    }

    /**
     * @param Request $request
     * @return array
     */
    public function sortables(Request $request)
    {
        $sorts = [];
        foreach (['id', 'name', 'email', 'created_at'] as $sort) {
            if ($request->get($sort)) {
                $sorts[] = $sort;
            }
        }

        return $sorts;
    }
}
