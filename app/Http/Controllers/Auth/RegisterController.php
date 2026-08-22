<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Providers\RouteServiceProvider;
use App\User;
use App\Guru;
use App\Siswa;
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
    protected $redirectTo = RouteServiceProvider::HOME;

    /**
     * Create a new controller instance.
     *
     * @return void
     */
    public function __construct()
    {
        $this->middleware('guest');
    }

    /**
     * Get a validator for an incoming registration request.
     *
     * @param  array  $data
     * @return \Illuminate\Contracts\Validation\Validator
     */
    protected function validator(array $data)
    {
        $messages = [
            'nomer.required' => 'Nomor Induk Siswa (NIS) wajib diisi.',
            'email.required' => 'Alamat email wajib diisi.',
            'email.email' => 'Format email tidak valid.',
            'email.unique' => 'Email ini sudah terdaftar di sistem.',
            'password.required' => 'Password wajib diisi.',
            'password.min' => 'Password minimal harus 8 karakter.',
            'password.confirmed' => 'Konfirmasi password tidak cocok.',
        ];

        $validator = Validator::make($data, [
            'nomer' => ['required', 'string'],
            'email' => ['required', 'string', 'email', 'max:255', 'unique:users'],
            'password' => ['required', 'string', 'min:8', 'confirmed'],
        ], $messages);

        $validator->after(function ($validator) use ($data) {
            $role = $data['role'] ?? 'Siswa';
            if ($role === 'Guru') {
                $validator->errors()->add('role', 'Pendaftaran akun Guru hanya dapat dilakukan oleh Administrator Sekolah.');
                return;
            }

            $nomer = $data['nomer'] ?? '';
            if ($nomer) {
                $siswa = Siswa::where('no_induk', $nomer)->first();
                if (!$siswa) {
                    $validator->errors()->add('nomer', 'Maaf, NIS (' . $nomer . ') tidak ditemukan dalam data pokok Siswa.');
                } else {
                    $userExists = User::where('no_induk', $nomer)->exists();
                    if ($userExists) {
                        $validator->errors()->add('nomer', 'Siswa dengan NIS ini sudah memiliki akun. Silakan login atau hubungi Administrator.');
                    }
                }
            }
        });

        return $validator;
    }

    /**
     * Create a new user instance after a valid registration.
     *
     * @param  array  $data
     * @return \App\User
     */
    protected function create(array $data)
    {
        $siswa = Siswa::where('no_induk', $data['nomer'])->firstOrFail();

        return User::create([
            'name' => $siswa->nama_siswa,
            'email' => $data['email'],
            'password' => Hash::make($data['password']),
            'role' => 'Siswa',
            'no_induk' => $data['nomer'],
        ]);
    }
}
