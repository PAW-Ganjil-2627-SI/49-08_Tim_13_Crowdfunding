
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin - Kelola Donasi</title>
    <link rel="stylesheet" href="{{ asset('assests/css/style.css') }}">
</head>
<body style="background:#f7f9fc;">

<div class="container" style="padding:40px 0;">

    <div style="display:flex; justify-content:space-between; align-items:center;">
        <div>
            <h2 style="color:#071a40;">Kelola Donasi</h2>
            <p>Verifikasi donasi yang masuk ke campaign.</p>
            <strong>Login sebagai:</strong> {{ Auth::user()->name }}
        </div>

        <div>
            <a href="{{ route('admin.campaigns.index') }}" class="btn btn-outline">
                Kembali ke Admin
            </a>
        </div>
    </div>

    @if(session('success'))
        <div style="background:#d4edda;color:#155724;padding:12px;margin:20px 0;border-radius:6px;">
            {{ session('success') }}
        </div>
    @endif

    @if(session('error'))
        <div style="background:#f8d7da;color:#721c24;padding:12px;margin:20px 0;border-radius:6px;">
            {{ session('error') }}
        </div>
    @endif

    <div style="overflow-x:auto; margin-top:25px;">
        <table class="table">
            <thead>
                <tr>
                    <th>No</th>
                    <th>Donatur</th>
                    <th>Campaign</th>
                    <th>Nominal</th>
                    <th>Metode</th>
                    <th>Status</th>
                    <th>Aksi</th>
                </tr>
            </thead>

            <tbody>
                @forelse($donations as $key => $donation)
                    <tr>
                        <td>{{ $key + 1 }}</td>

                        <td>{{ $donation->donor_name }}</td>

                        <td>{{ $donation->campaign_name }}</td>

                        <td>
                            Rp {{ number_format($donation->amount, 0, ',', '.') }}
                        </td>

                        <td>{{ $donation->bank_name ?? '-' }}</td>

                        <td>
                            @if($donation->status == 'pending')
                                <span style="color:#d97706;font-weight:bold;">
                                    Pending
                                </span>
                            @elseif($donation->status == 'verified')
                                <span style="color:#16a34a;font-weight:bold;">
                                    Verified
                                </span>
                            @else
                                <span style="color:#dc2626;font-weight:bold;">
                                    Rejected
                                </span>
                            @endif
                        </td>

                        <td>
                            @if($donation->status == 'pending')

                                <form action="{{ route('admin.donations.verify', $donation->id) }}"
                                      method="POST" style="display:inline;">
                                    @csrf
                                    <button type="submit"
                                            class="btn btn-primary"
                                            onclick="return confirm('Verifikasi donasi ini?')">
                                        Verifikasi
                                    </button>
                                </form>

                                <form action="{{ route('admin.donations.reject', $donation->id) }}"
                                      method="POST" style="display:inline;">
                                    @csrf
                                    <button type="submit"
                                            class="btn btn-danger"
                                            onclick="return confirm('Tolak donasi ini?')">
                                        Tolak
                                    </button>
                                </form>

                            @else
                                <span style="color:#64748b;">Sudah diproses</span>
                            @endif
                        </td>
                    </tr>

                @empty
                    <tr>
                        <td colspan="7" style="text-align:center;">
                            Belum ada donasi masuk.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

</div>

</body>
</html>
