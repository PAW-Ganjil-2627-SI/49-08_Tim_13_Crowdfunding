<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class AdminDonationController extends Controller
{
    private function checkAdmin()
    {
        abort_unless(
            Auth::check() &&
            in_array(Auth::user()->role, ['admin', 'staff']),
            403,
            'Anda tidak memiliki akses.'
        );
    }

    public function index()
    {
        $this->checkAdmin();

        $donations = DB::table('donations')
            ->leftJoin('payment_methods', 'donations.payment_method_id', '=', 'payment_methods.id')
            ->select(
                'donations.*',
                'payment_methods.bank_name'
            )
            ->orderByDesc('donations.created_at')
            ->get();

        return view('admin.donations.index', compact('donations'));
    }

    public function verify($id)
    {
        $this->checkAdmin();

        $result = DB::transaction(function () use ($id) {
            $donation = DB::table('donations')
                ->where('id', $id)
                ->lockForUpdate()
                ->first();

            if (!$donation) {
                return 'not_found';
            }

            if ($donation->status !== 'pending') {
                return 'already_processed';
            }

            if (!$donation->campaign_id) {
                return 'campaign_missing';
            }

            $campaign = DB::table('campaigns')
                ->where('id', $donation->campaign_id)
                ->lockForUpdate()
                ->first();

            if (!$campaign) {
                return 'campaign_missing';
            }

            DB::table('donations')
                ->where('id', $id)
                ->update(['status' => 'verified']);

            DB::table('campaigns')
                ->where('id', $donation->campaign_id)
                ->increment('current_amount', $donation->amount);

            return 'success';
        });

        if ($result === 'not_found') {
            abort(404, 'Donasi tidak ditemukan.');
        }

        if ($result === 'already_processed') {
            return back()->with('error', 'Donasi ini sudah diproses sebelumnya.');
        }

        if ($result === 'campaign_missing') {
            return back()->with('error', 'Campaign terkait tidak ditemukan.');
        }

        return back()->with('success', 'Donasi berhasil diverifikasi dan saldo campaign bertambah.');
    }

    public function reject($id)
    {
        $this->checkAdmin();

        $result = DB::transaction(function () use ($id) {
            $donation = DB::table('donations')
                ->where('id', $id)
                ->lockForUpdate()
                ->first();

            if (!$donation) {
                return 'not_found';
            }

            if ($donation->status !== 'pending') {
                return 'already_processed';
            }

            DB::table('donations')
                ->where('id', $id)
                ->update(['status' => 'rejected']);

            return 'success';
        });

        if ($result === 'not_found') {
            abort(404, 'Donasi tidak ditemukan.');
        }

        if ($result === 'already_processed') {
            return back()->with('error', 'Donasi ini sudah diproses sebelumnya.');
        }

        return back()->with('success', 'Donasi berhasil ditolak.');
    }
}
