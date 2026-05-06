@extends('layouts.app')

@section('content')
<div class="container">
    <div class="card">
        <div class="card-header d-flex justify-content-between align-items-center">
            <h4 class="card-title">Data Kosan</h4>
            <a href="{{ route('bangunan.create') }}" class="btn btn-primary">Tambah Data</a>
        </div>
        
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-bordered">
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>ALAMAT</th>
                            <th>Luas Kamar</th>
                            <th>Jenis Kamar</th>
                            <th>Is Full</th>
                            <th>Harga</th>
                            <th>Opsi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($bangunans as $index => $item)
                        <tr>
                            <td>{{ $index + 1 }}</td>
                            <td>{{ $item->alamat }}</td>
                            <td>{{ $item->luas_kamar }}</td>
                            <td>{{ $item->jenis_kamar }}</td>
                            <td>{{ $item->is_full }}</td>
                            <td>{{ $item->harga }}</td>
                            <td>
                                <div class="dropdown">
                                    <a class="btn btn-outline-secondary dropdown-toggle" href="#" role="button" data-bs-toggle="dropdown" aria-expanded="false">
                                        Aksi
                                    </a>

                                    <ul class="dropdown-menu">
                                        <li>
                                            <a class="dropdown-item" href="{{ route('bangunan.edit', $item->id) }}">Edit</a>
                                        </li>
                                        <li>
                                            
                                            <button type="button" class="dropdown-item text-danger" data-bs-toggle="modal" data-bs-target="#confirmDeleteModal{{ $item->id }}">
                                                Delete Data
                                            </button>
                                        </li>
                                    </ul>
                                </div>
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

@foreach ($bangunans as $item)
<div class="modal fade" id="confirmDeleteModal{{ $item->id }}" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h1 class="modal-title fs-5">Lanjutkan Penghapusan Data?</h1>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <p>Data akan terhapus secara permanen. Klik <b>Lanjutkan</b> untuk menghapus data.</p>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>

                <form action="{{ route('bangunan.destroy', $item->id) }}" method="POST">
                    @csrf
                    @method('DELETE')
                    {{-- Ganti type="button" menjadi type="submit" agar form terkirim --}}
                    <button type="submit" class="btn btn-danger">Lanjutkan</button>
                </form>
            </div>
        </div>
    </div>
</div>
@endforeach

@endsection