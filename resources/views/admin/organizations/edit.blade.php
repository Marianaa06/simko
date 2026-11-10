
@extends('layouts.admin')

@section('title', 'Edit Data Organisasi')
@section('header', 'Edit Data Organisasi')
@section('subtitle', 'Kelola seluruh organisasi yang terdaftar di SIMKO')

@section('content')
    <style>
        body {
            font-family: Arial, sans-serif;
            background: #f4f6fa;
            padding: 30px;
            color: #263247;
        }

        .container {
            max-width: 650px;
            margin: auto;
            background: white;
            padding: 28px;
            border-radius: 12px;
        }

        h1 { margin-top: 0; }

        label {
            display: block;
            margin: 18px 0 7px;
            font-weight: bold;
        }

        input, select, textarea {
            width: 100%;
            box-sizing: border-box;
            padding: 11px;
            border: 1px solid #d1d5db;
            border-radius: 7px;
            font-size: 14px;
        }

        textarea {
            min-height: 110px;
            resize: vertical;
        }

        .error {
            color: #dc2626;
            font-size: 13px;
            margin-top: 5px;
        }

        .btn {
            display: inline-block;
            margin-top: 22px;
            padding: 11px 18px;
            border-radius: 7px;
            text-decoration: none;
            border: none;
            cursor: pointer;
            font-size: 14px;
        }

        .btn-primary { background: #2563eb; color: white; }
        .btn-secondary { background: #e5e7eb; color: #263247; }
    </style>
</head>
<body>
    <div class="container">
        <h1>Edit Organisasi</h1>
        <p>Perbarui informasi organisasi.</p>

        <form action="{{ route('admin.organizations.update', $organization) }}" method="POST">
            @csrf
            @method('PUT')

            <label for="name">Nama Organisasi</label>
            <input
                type="text"
                id="name"
                name="name"
                value="{{ old('name', $organization->name) }}"
                required
            >
            @error('name')
                <div class="error">{{ $message }}</div>
            @enderror

            <label for="type">Jenis Organisasi</label>
            <select id="type" name="type" required>
                <option value="">-- Pilih Jenis --</option>
                @foreach (['BEM', 'HMJ', 'UKM', 'Lainnya'] as $type)
                    <option value="{{ $type }}"
                        {{ old('type', $organization->type) == $type ? 'selected' : '' }}>
                        {{ $type }}
                    </option>
                @endforeach
            </select>
            @error('type')
                <div class="error">{{ $message }}</div>
            @enderror

            <label for="description">Deskripsi</label>
            <textarea id="description" name="description">{{ old('description', $organization->description) }}</textarea>
            @error('description')
                <div class="error">{{ $message }}</div>
            @enderror

            <button type="submit" class="btn btn-primary">Simpan Perubahan</button>

            <a href="{{ route('admin.organizations.index') }}" class="btn btn-secondary">
                Kembali
            </a>
        </form>
    </div>
</body>
</html>

@endsection