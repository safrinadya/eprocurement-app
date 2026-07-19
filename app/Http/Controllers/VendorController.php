<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use App\Models\User;
use App\Models\Vendor;

class VendorController extends Controller
{
    /**
     * Menampilkan daftar vendor
     */
    public function index()
    {
        $vendors = Vendor::with('user')->get();

        return view('page.vendor.index', [
            'vendors' => $vendors,
            'selectedVendor' => null
        ]);
    }

    /**
     * Menampilkan detail vendor
     */
    public function show($id)
    {
        $vendors = Vendor::with('user')->get();

        $selectedVendor = Vendor::with('user')->findOrFail($id);

        return view('page.vendor.index', compact(
            'vendors',
            'selectedVendor'
        ));
    }

    /**
     * Simpan vendor baru
     */
    public function store(Request $request)
    {
        $request->validate([
            'name'           => 'required|string|max:255',
            'email'          => 'required|email|unique:users,email',
            'password'       => 'required|min:8',

            'vendor_name'    => 'required|string|max:255',
            'npwp'           => 'required|unique:vendors,npwp',
            'address'        => 'required',
            'phone'          => 'required',
            'company_email'  => 'nullable|email',
        ]);

        // Simpan akun user
        $user = User::create([
            'name'     => $request->name,
            'email'    => $request->email,
            'password' => Hash::make($request->password),
            'role'     => 'vendor',
            'status'   => 'aktif',
        ]);

        // Simpan data vendor
        Vendor::create([
            'user_id'        => $user->id,
            'vendor_name'    => $request->vendor_name,
            'address'        => $request->address,
            'npwp'           => $request->npwp,
            'phone'          => $request->phone,
            'company_email'  => $request->company_email,
            'status'         => 'terverifikasi',
        ]);

        return redirect()
            ->route('vendor.index')
            ->with('success', 'Vendor berhasil ditambahkan.');
    }

    /**
     * Halaman edit vendor
     */
    public function edit($id)
    {
        $vendor = Vendor::findOrFail($id);

        return view('page.vendor.edit', compact('vendor'));
    }

    /**
     * Update data vendor
     */
    public function update(Request $request, $id)
    {
        $vendor = Vendor::findOrFail($id);

        $request->validate([
            'vendor_name' => 'required',
            'address'     => 'required',
            'npwp'        => 'required',
            'phone'       => 'required',
            'company_email' => 'nullable|email',
        ]);

        $vendor->update([
            'vendor_name'   => $request->vendor_name,
            'address'       => $request->address,
            'npwp'          => $request->npwp,
            'phone'         => $request->phone,
            'company_email' => $request->company_email,
        ]);

        return redirect()
            ->route('vendor.index')
            ->with('success', 'Data vendor berhasil diperbarui.');
    }

    /**
     * Hapus vendor
     */
    public function destroy($id)
    {
        $vendor = Vendor::findOrFail($id);

        $vendor->delete();

        return redirect()
            ->route('vendor.index')
            ->with('success', 'Vendor berhasil dihapus.');
    }

    /**
     * Verifikasi vendor
     */
    public function verifikasi($id)
    {
        $vendor = Vendor::findOrFail($id);

        $vendor->update([
            'status' => 'terverifikasi'
        ]);

        return redirect()->back()
            ->with('success', 'Vendor berhasil diverifikasi.');
    }

    /**
     * Tolak vendor
     */
    public function tolak($id)
    {
        $vendor = Vendor::findOrFail($id);

        $vendor->update([
            'status' => 'ditolak'
        ]);

        return redirect()->back()
            ->with('success', 'Vendor ditolak.');
    }

    /**
     * Kembalikan berkas vendor
     */
    public function kembalikan($id)
    {
        $vendor = Vendor::findOrFail($id);

        $vendor->update([
            'status' => 'dikembalikan'
        ]);

        return redirect()->back()
            ->with('success', 'Berkas vendor dikembalikan.');
    }

    /**
     * Aktifkan akun vendor
     */
    public function aktif($id)
{
    $vendor = Vendor::with('user')->findOrFail($id);

    $vendor->user->update([
        'status' => 'aktif'
    ]);

    return redirect()
            ->route('vendor.index')
            ->with('aktif', $vendor->vendor_name);
}

    public function nonaktif($id)
{
    $vendor = Vendor::with('user')->findOrFail($id);

    $vendor->user->update([
        'status' => 'nonaktif'
    ]);

    return redirect()
            ->route('vendor.index')
            ->with('nonaktif', $vendor->vendor_name);
}
}