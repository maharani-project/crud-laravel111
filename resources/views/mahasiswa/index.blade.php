@extends('layouts.app')

@section('content')
<div class="container">
    <h2 class="mb-4">Daftar Mahasiswa</h2>

    <div class="mb-3 d-flex justify-content-between">
        <form method="GET" action="{{ route('mahasiswa.index') }}" class="d-flex gap-2">
            <input type="text" name="q" class="form-control" placeholder="Cari nama / NIM / email..." value="{{ request('q') }}">
            <select name="per_page" class="form-select" onchange="this.form.submit()">
                @foreach([5,10,20,50] as $size)
                    <option value="{{ $size }}" {{ request('per_page',10)==$size ? 'selected' : '' }}>{{ $size }}/hal</option>
                @endforeach
            </select>
            <button class="btn btn-primary" type="submit">Cari</button>
        </form>

        <div>
            <a href="{{ route('mahasiswa.create') }}" class="btn btn-success">+ Tambah</a>
            <a href="{{ route('mahasiswa.export.excel', ['q' => request('q')]) }}" class="btn btn-success">Export Excel</a>
            <a href="{{ route('mahasiswa.export.pdf', ['q' => request('q')]) }}" class="btn btn-danger">Export PDF</a>
        </div>
    </div>

    <table class="table table-bordered align-middle text-center">
        <thead class="table-light">
            <tr>
                <th>ID</th>
                <th>Nama</th>
                <th>NIM</th>
                <th>Email</th>
                <th>Dibuat Pada</th>
                <th>Aksi</th>
            </tr>
        </thead>
        <tbody>
            @foreach($mahasiswas as $mhs)
            <tr>
                <td>{{ $mhs->id }}</td>
                <td>{{ $mhs->nama }}</td>
                <td>{{ $mhs->nim }}</td>
                <td>{{ $mhs->email }}</td>
                <td>{{ $mhs->created_at }}</td>
                <td>
                    <a href="{{ route('mahasiswa.edit', $mhs->id) }}" class="btn btn-warning btn-sm">Edit</a>
                    <form action="{{ route('mahasiswa.destroy', $mhs->id) }}" method="POST" class="d-inline">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="btn btn-danger btn-sm" onclick="return confirm('Yakin mau hapus?')">Hapus</button>
                    </form>
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>

    <div class="d-flex justify-content-center mt-4">
    {{ $mahasiswas->onEachSide(1)->links('pagination::bootstrap-5') }}
</div>

@endsection
