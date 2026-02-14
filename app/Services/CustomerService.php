<?php

namespace App\Services;

use App\Models\Customer;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class CustomerService
{
    public function findOrCreate($phone, $name, $email = null): Customer
    {
        $customer = $this->findByPhone($phone);

        if (!$customer) {
            $customer = Customer::create([
                'name' => $name,
                'phone' => $phone,
                'email' => $email,
                'qr_key' => $this->generateQrKey(),
                'customer_code' => $this->generateCustomerCode(),
            ]);
        }

        return $customer;
    }

    public function generateQrKey(): string
    {
        do {
            $key = bin2hex(random_bytes(32));
        } while (Customer::where('qr_key', $key)->exists());

        return $key;
    }

    public function generateCustomerCode(): string
    {
        return DB::transaction(function () {
            // Lock the table for concurrent requests if possible,
            // or just rely on the transaction and unique constraint.
            // In SQLite, the whole DB is locked anyway.

            $last = Customer::withTrashed()->lockForUpdate()->max('customer_code') ?? '099999';
            $next = str_pad((int)$last + 1, 6, '0', STR_PAD_LEFT);

            // Start from 100000 if it was empty
            if ((int)$next < 100000) {
                $next = '100000';
            }

            return $next;
        });
    }

    public function findByQrKey($key): ?Customer
    {
        return Customer::where('qr_key', $key)->first();
    }

    public function findByPhone($phone): ?Customer
    {
        return Customer::where('phone', $phone)->first();
    }

    public function findByCustomerCode($code): ?Customer
    {
        return Customer::where('customer_code', $code)->first();
    }
}
