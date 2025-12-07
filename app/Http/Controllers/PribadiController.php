<?php

namespace App\Http\Controllers;

use App\Models\Pribadi;
use Illuminate\Http\Request;

class PribadiController extends Controller
{
    public function index()
    {
        $pribadi = Pribadi::orderBy('id_pribadi','desc')->paginate(5);
        return view('pribadi.index', compact('pribadi'));
    }

    public function create()
    {
        return view('pribadi.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'nik' => 'required',
            'nama_mahasiswa' => 'required',
            'tempat_lahir' => 'required',
            'tanggal_lahir' => 'required',
        ]);

        Pribadi::create($request->post());

        return redirect()->route('pribadi.index')
                         ->with('success','Data Mahasiswa Berhasil disimpan.');
    }

    public function edit(Pribadi $pribadi)
    {
        return view('pribadi.edit', compact('pribadi'));
    }

    public function update(Request $request, Pribadi $pribadi)
    {
        $request->validate([
            'nik' => 'required',
            'nama_mahasiswa' => 'required',
            'tempat_lahir' => 'required',
            'tanggal_lahir' => 'required',
        ]);

        $pribadi->fill($request->post())->save();

        return redirect()->route('pribadi.index')
                         ->with('success','Data Pribadi berhasil di updated');
    }

    public function destroy(Pribadi $pribadi)
    {
        $pribadi->delete();

        return redirect()->route('pribadi.index')
                         ->with('success','Data Pribadi berhasil di deleted');
    }
}
