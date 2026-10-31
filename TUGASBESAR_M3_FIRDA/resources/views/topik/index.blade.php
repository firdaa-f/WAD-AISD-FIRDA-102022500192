@extends('layouts.app')

@section('title', 'Topik dan Bidang Minat')

@section('content')
    <h1>Data Topik dan Bidang Minat</h1>

    @if (session('pesan'))
        <p style="text-align:center;"><b>{{ session('pesan') }}</b></p>
    @endif

    @if ($errors->any())
        <div class="form" style="color:red;">
            <ul>
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <div class="form">
        <h2>Tambah topik</h2>

        <form action="{{ route('topik.store') }}" method="POST">
            @csrf

            <label><b>Nama Topik</b></label>
            <input type="text" name="nama_topik" value="{{ old('nama_topik') }}" placeholder="Masukkan nama topik" required>

            <label><b>Bidang Ilmu</b></label>
            <select name="bidang_ilmu" required>
                <option value="">Pilih bidang ilmu</option>
                @foreach ($daftarBidang as $bidang)
                    <option value="{{ $bidang }}" {{ old('bidang_ilmu') == $bidang ? 'selected' : '' }}>
                        {{ $bidang }}
                    </option>
                @endforeach
            </select>

            <label><b>Kata Kunci</b></label>
            <input type="text" name="kata_kunci" value="{{ old('kata_kunci') }}" placeholder="Contoh: Database, AI" required>

            <label><b>Deskripsi Fokus</b></label>
            <textarea name="deskripsi" placeholder="Masukkan deskripsi" required>{{ old('deskripsi') }}</textarea>

            <button type="submit">Simpan</button>
        </form>
    </div>

    <h2>Daftar Topik</h2>

    <table>
        <tr>
            <th>No</th>
            <th>Nama Topik</th>
            <th>Bidang Ilmu</th>
            <th>Kata Kunci</th>
            <th>Deskripsi</th>
            <th>Aksi</th>
        </tr>

        @forelse ($topik as $row)
            <tr>
                <td>{{ $loop->iteration }}</td>
                <td>{{ $row->nama_topik }}</td>
                <td>{{ $row->bidang_ilmu }}</td>
                <td>{{ $row->kata_kunci }}</td>
                <td>{{ $row->deskripsi }}</td>
                <td>
                    <a href="{{ route('topik.edit', $row->id) }}">Edit</a> |
                    <form action="{{ route('topik.destroy', $row->id) }}" method="POST" style="display:inline;"
                          onsubmit="return confirm('Yakin ingin menghapus topik ini?')">
                        @csrf
                        @method('DELETE')
                        <button type="submit" style="margin:0;padding:0;background:none;color:blue;text-decoration:underline;cursor:pointer;">Hapus</button>
                    </form>
                </td>
            </tr>
        @empty
            <tr>
                <td colspan="6" style="text-align:center;">Belum ada topik.</td>
            </tr>
        @endforelse
    </table>
@endsection
