<?php

namespace App\Http\Controllers;

use App\Models\Customer;
use Illuminate\Http\Request;

class CustomerController extends Controller
{
   
    public function index(Request $request)
    {
        $query = Customer::orderBy('created_at', 'desc');

        if ($request->has('search') && $request->search != '') {
            $query->where('customer_name', 'like', '%' . $request->search . '%');
        }

        $customers = $query->paginate(10);
        return view('customers.index', compact('customers'));
    }

    
    public function create()
    {
        return view('customers.create');
    }

    public function store(Request $request)
    {
        $request->validate(
            [
                'customer_code' => 'required|unique:customers,customer_code',
                'customer_name' => 'required',
                'email' => 'required|email',
                'phone' => 'required',
                'address' => 'required',
                'city' => 'required',
                'province' => 'required',
                'postal_code' => 'required',
                'status' => 'required|in:0,1'
            ],
            [
                'customer_code.required' => 'Kode customer wajib diisi',
                'customer_code.unique'   => 'Kode customer sudah digunakan',
                'customer_code.max'      => 'Kode customer maksimal 5 karakter',
                'customer_name.required' => 'Nama customer wajib diisi',
                'address.required'       => 'Alamat wajib diisi',
                'province.required'         => 'Provinsi wajib diisi',
                'postal_code.integer'          => 'Kode Pos harus berupa angka',
                'phone.max'              => 'Nomor telepon maksimal 15 karakter',
            ]
        );

        Customer::create($request->all());

        return redirect()->route('customers.index')->with('success', 'Customer berhasil ditambahkan.');
    }

   
    public function edit(Customer $customer)
    {
        return view('customers.edit', compact('customer'));
    }

    public function update(Request $request, Customer $customer)
    {
        $request->validate(
            [
                'customer_code' => 'required|unique:customers,customer_code,' . $customer->id,
                'customer_name' => 'required',
                'email' => 'required|email',
                'phone' => 'required',
                'address' => 'required',
                'city' => 'required',
                'province' => 'required',
                'postal_code' => 'required',
                'status' => 'required|in:0,1'
            ],
            [
                'customer_code.required' => 'Kode customer wajib diisi',
                'customer_code.unique'   => 'Kode customer sudah digunakan',
                'customer_code.max'      => 'Kode customer maksimal 5 karakter',
                'customer_name.required' => 'Nama customer wajib diisi',
                'address.required'       => 'Alamat wajib diisi',
                'province.required'         => 'Provinsi wajib diisi',
                'postal_code.integer'          => 'Kode Pos harus berupa angka',
                'phone.max'              => 'Nomor telepon maksimal 15 karakter',
            ]
        );

        $customer->update($request->all());

        return redirect()->route('customers.index')->with('success', 'Customer berhasil diupdate.');
    }

   
    public function destroy(Customer $customer)
    {
        $customer->delete();
        return redirect()->route('customers.index')->with('success', 'Customer berhasil dihapus.');
    }
}
