<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rules\Password;
use Illuminate\Validation\ValidationException;
use Illuminate\Validation\Rule;
use Illuminate\Support\Facades\DB;



class KaryawanController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $petugas=User::paginate(10);
        return view('karyawan',compact('petugas'));
    }

    public function login()
    {
        if(!empty(Auth::User())){
            return redirect('/');
        }else{
            return view('login');
        };
    }

    public function proseslogin(Request $request)
    {
        $data=[
            "username" => $request->username,
            "password" => $request->password
        ];
        if(Auth::attempt($data)){
            return redirect('/');
        }else{
            return redirect('/login')->with('false','Akun tidak terdaftar');
        }
    }

    public function logout()
    {
        Auth::logout();
        return redirect('/login')->with('success','Anda sudah logout');
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        DB::transaction(function () use ($request) {
        $request->validate([
            'nama_petugas' => 'required|string|max:100',
            'Jenis_kelamin' => 'required|in:laki-laki,perempuan',
            'username' => 'required|unique:petugas,username|max:100',
            'password' => ['required',
                            'confirmed',
                            \Illuminate\Validation\Rules\Password::min(7)
                            ->letters()
                            ->mixedCase()
                            ->numbers()
                            ->symbols()
                            ],
            'alamat' => 'required|string|max:1000',
            'level' => 'required|in:admin,kasir',
        ]);
        $tambahkaryawan= new User();
        $tambahkaryawan->nama_petugas=$request->nama_petugas;
        $tambahkaryawan->Jenis_kelamin=$request->Jenis_kelamin;
        $tambahkaryawan->username=$request->username;
        $tambahkaryawan->password= Hash::make($request->password);
        $tambahkaryawan->alamat=$request->alamat;
        $tambahkaryawan->tgl_rekrut=now();
        $tambahkaryawan->level=$request->level;
        $tambahkaryawan->save();

        });
        return redirect('/petugas')->with('success','Data Karyawan Baru telah Ditambahkan');
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        
        $updatekaryawan= User::findOrFail($id);
        $request->validate([
            'nama_petugas' => 'required|string|max:100',
            'Jenis_kelamin' => 'required|in:laki-laki,perempuan',
            'username' => ['required','max:100',Rule::unique('petugas', 'username')->ignore($id),],
            'password' => [
            'nullable',
            'confirmed',
            Password::min(7)
                ->letters()
                ->mixedCase()
                ->numbers()
                ->symbols()
                ],
            'alamat' => 'required|string|max:1000',
            'level' => 'required|in:admin,kasir',
        ]);
        DB::transaction(function () use ($request, $updatekaryawan) {
        $updatekaryawan->nama_petugas=$request->nama_petugas;
        $updatekaryawan->Jenis_kelamin=$request->Jenis_kelamin;
        $updatekaryawan->username=$request->username;
        $updatekaryawan->alamat=$request->alamat;
        $updatekaryawan->level=$request->level;
        // Password hanya diubah jika diisi
        if ($request->filled('password')) {
            $updatekaryawan->password = Hash::make($request->password);
        }
        $updatekaryawan->save();

        });
        return redirect()->route('petugas.index')->with('success','Data Karyawan Berhasil di Perbarui');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $hapuskaryawan=User::findOrFail($id);
        $hapuskaryawan->delete();

        return redirect()->route('petugas.index')->with('success','Data Karyawan Berhasil di Hapus');
    }
}
