<?php

namespace App\Http\Controllers\Customer;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\{Mail, Storage};


class RayanController extends Controller
{
    public function index()
    {
        $r = config('rayan');
        $schema = array_filter([
            '@context' => 'https://schema.org', '@type' => 'Organization',
            'name' => 'رایان (Rayan)', 'url' => route('rayan'), 'description' => $r['intro'],
            'telephone' => $r['phone'], 'email' => $r['email'], 'address' => $r['address'],
            'sameAs' => array_values(array_filter($r['socials'])),
        ]);
        return view('Customer.rayan.index', compact('r', 'schema'));
    }

    public function contact(Request $request)
    {
        $data = $request->validate([
            'name' => 'required|string|max:80',
            'contact' => 'required|string|max:120',
            'message' => 'required|string|max:2000',
            'website' => 'prohibited', // تله ربات
        ], ['required' => 'تکمیل این فیلد لازم است.', 'max' => 'متن واردشده طولانی است.']);

        // اول ذخیره می‌شود تا با خطای ایمیل درخواستی گم نشود
        Storage::disk('local')->append('rayan-leads.jsonl', json_encode($data + ['at' => now()->toDateTimeString()], JSON_UNESCAPED_UNICODE));
        if ($to = config('rayan.email')) {
            rescue(fn () => Mail::raw(implode("\n", $data), fn ($m) => $m->to($to)->subject('درخواست همکاری')));
        }
        return redirect()->to(route('rayan').'#contact')->with('sent', true);
    }
}
