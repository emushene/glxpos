<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Services\GalaxyPOSService;
use App\Models\Tenant;
use Illuminate\Foundation\Auth\RegistersUsers;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;

class RegisterController extends Controller
{
    /*
    |--------------------------------------------------------------------------
    | Register Controller
    |--------------------------------------------------------------------------
    |
    | This controller handles the registration of new users as well as their
    | validation and creation. By default this controller uses a trait to
    | provide this functionality without requiring any additional code.
    |
    */

    use RegistersUsers;

    /**
     * Where to redirect users after registration.
     *
     * @var string
     */
    protected $redirectTo = '/home';

    protected $galaxyPOSService;

    /**
     * Create a new controller instance.
     *
     * @return void
     */
    public function __construct(GalaxyPOSService $galaxyPOSService)
    {
        $this->middleware('guest');
        $this->galaxyPOSService = $galaxyPOSService;
    }

    /**
     * Get a validator for an incoming registration request.
     *
     * @param  array  $data
     * @return \Illuminate\Contracts\Validation\Validator
     */
    protected function validator(array $data)
    {
        return Validator::make($data, [
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'email', 'max:255', 'unique:users'],
            'password' => ['required', 'string', 'min:8', 'confirmed'],
        ]);
    }

    /**
     * Create a new user instance after a valid registration.
     *
     * @param  array  $data
     * @return \App\Models\User
     */
    protected function create(array $data)
    {
        $user = User::create([
            'name' => $data['name'],
            'email' => $data['email'],
            'password' => Hash::make($data['password']),
        ]);

        $tenant = Tenant::create([
            'user_id' => $user->id,
            'subdomain' => strtolower(preg_replace('/[^A-Za-z0-9]/', '', $data['name'])) . uniqid(),
        ]);

        $this->galaxyPOSService->provisionTenantAndUser($tenant, $user);

        $tenant->refresh(); // Refresh the tenant object

        return $user;
    }
}
