<?php

namespace App\Http\Controllers;

use App\Models\Customer;
use Illuminate\Http\Request;

class CustomerController extends Controller
{
    public function store(Request $request)
    {
        $data = $request->validate([
            'name'         => 'required|string|max:100|unique:customers,name',
            'type'         => 'nullable|string|max:100',
            'credit_limit' => 'nullable|numeric|min:0',
            'pic_name'     => 'nullable|string|max:100',
            'phone'        => 'nullable|string|max:20',
        ], [
            'name.unique' => 'Nama pelanggan sudah terdaftar.',
            'name.required' => 'Nama pelanggan wajib diisi.',
        ]);

        $customer = Customer::create($data);

        return back()->with('success', "Pelanggan \"{$customer->name}\" berhasil ditambahkan.");
    }

    public function updateContact(Request $request, Customer $customer)
    {
        $data = $request->validate([
            'pic_name' => 'nullable|string|max:100',
            'phone'    => 'nullable|string|max:20',
        ]);

        $customer->update($data);

        return back()->with('success', "Kontak {$customer->name} berhasil diperbarui.");
    }
}