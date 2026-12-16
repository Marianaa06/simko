
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pilih Organisasi - SIMKO</title>

    <style>
        * {
            box-sizing: border-box;
            margin: 0;
            padding: 0;
            font-family: "Segoe UI", Arial, sans-serif;
        }

        body {
            min-height: 100vh;
            background: #f5f7fc;
            color: #172554;
            display: flex;
            justify-content: center;
            align-items: center;
            padding: 25px;
        }

        .container {
            width: 100%;
            max-width: 650px;
        }

        .header {
            text-align: center;
            margin-bottom: 30px;
        }

        .logo {
            font-size: 32px;
            font-weight: 800;
            color: #173b82;
            margin-bottom: 12px;
        }

        .logo span {
            color: #e9ad36;
        }

        .header h1 {
            font-size: 25px;
            margin-bottom: 8px;
        }

        .header p {
            color: #64748b;
            font-size: 14px;
        }

        .organization-list {
            display: grid;
            gap: 15px;
        }

        .organization-card {
            background: white;
            border: 1px solid #e2e8f0;
            border-radius: 14px;
            padding: 22px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 15px;
            box-shadow: 0 5px 18px rgba(15, 23, 42, 0.04);
        }

        .organization-info h3 {
            font-size: 17px;
            margin-bottom: 6px;
        }

        .organization-info p {
            color: #64748b;
            font-size: 13px;
        }

        .choose-button {
            border: none;
            background: #173b82;
            color: white;
            padding: 11px 18px;
            border-radius: 8px;
            font-weight: 600;
            cursor: pointer;
            white-space: nowrap;
        }

        .choose-button:hover {
            background: #2452a5;
        }

        .empty {
            background: white;
            border-radius: 14px;
            padding: 30px;
            text-align: center;
            color: #64748b;
        }

        .logout-form {
            margin-top: 18px;
        }

        .logout-button {
            border: 1px solid #cbd5e1;
            background: white;
            color: #173b82;
            padding: 10px 18px;
            border-radius: 8px;
            font-weight: 600;
            cursor: pointer;
        }

        .logout-button:hover {
            background: #eef2ff;
        }

        @media (max-width: 500px) {
            .organization-card {
                align-items: flex-start;
                flex-direction: column;
            }

            .choose-button {
                width: 100%;
            }
        }
    </style>
</head>

<body>
    <main class="container">
        <header class="header">
            <div class="logo">SIMKO<span>.</span></div>
            <h1>Pilih Organisasi</h1>
            <p>Pilih organisasi yang ingin kamu kelola.</p>
        </header>

        <section class="organization-list">
            @forelse ($organizations as $organization)
                <article class="organization-card">
                    <div class="organization-info">
                        <h3>{{ $organization->name }}</h3>
                        <p>{{ $organization->description ?? 'Organisasi SIMKO' }}</p>
                    </div>

                    <form action="{{ route('organizations.select') }}" method="POST">
                        @csrf
                        <input
                            type="hidden"
                            name="organization_id"
                            value="{{ $organization->id }}"
                        >
                        <button type="submit" class="choose-button">
                            Pilih Organisasi
                        </button>
                    </form>
                </article>
            @empty
                <div class="empty">
                    <h3>{{ $isSystemAdmin ? 'Belum Ada Organisasi Aktif' : 'Belum Ada Organisasi' }}</h3>

                    @if ($isSystemAdmin)
                        <p>Belum ada organisasi aktif. Tambahkan atau aktifkan organisasi terlebih dahulu melalui menu administrasi.</p>
                    @else
                        <p>Akun Anda belum terdaftar sebagai anggota organisasi aktif. Hubungi Admin atau Super Admin untuk menambahkan Anda ke organisasi, lalu muat ulang halaman ini.</p>
                    @endif

                    <form method="POST" action="{{ route('logout') }}" class="logout-form">
                        @csrf
                        <button type="submit" class="logout-button">
                            Logout
                        </button>
                    </form>
                </div>
            @endforelse
        </section>
    </main>

    @include('partials.idle-timeout')
</body>
</html>
