@extends('layouts.app')
@section('content')
    <div class="container">
        <div class="card">
            <div class="card-header d-flex justify-content-between align-items-center">
                <h4 class="card-title">Form Data Kosan</h4>
                <div>
                    <a href="{{ route('bangunan.index') }}">Kembali</a>
            </div>
        </div>
        <div class="card-body">
            <form action="{{ route('bangunan.store') }}" method="POST" class="">
                @csrf
        
                <div class="form-group my-2">
                    <label for="alamat">Alamat</label>
                    <input type="text" name="alamat" id="alamat" class="form-control @error('alamat')
                    is-invalid
                    @enderror" 
                    value="{{old('alamat') }}" autofocus>
                @error('alamat')
                <small class="text-danger">{{ $message}}</small>
                @enderror
                </div>
                <div class="form-group my-2">
                    <label for="luas_kamar">Luas Kamar</label>
                        <input type="text" name="luas_kamar" id="luas_kamar" class="form-control">
                        @error('luas_kamar')
                <small class="text-danger">{{ $message}}</small>
                @enderror
                </div>
                <div class="form-group my-2">
                    <label for="jenis_kamar">Jenis Kamar</label>
                    <select name="jenis_kamar" id="jenis_kamar" class="form-control">
                        @error('jenis_kamar')
                <small class="text-danger">{{ $message}}</small>
                @enderror
                        <option value="">Pilih Jenis Kelamin</option>
                        <option value="laki-laki" {{ old('jenis_kamar') == 'laki-laki' ? 'selected' : '' }}>Laki - Laki</option>
                        <option value="perempuan" {{ old('jenis_kamar') == 'perempuan' ? 'selected' : '' }}>Perempuan</option>
                        <option value="campuran" {{ old('jenis_kamar') == 'campuran' ? 'selected' : '' }}>Campuran</option>
                    </select>
                </div>
                <div class="form-group my-2">
                    <label for="is_full">Is Full</label>
                        <input type="text" name="is_full" id="is_full" class="form-control">
                        @error('is_full')
                <small class="text-danger">{{ $message}}</small>
                @enderror
                </div>
                <div class="form-group my-2">
                    <label for="harga">Harga</label>
                        <input type="text" name="harga" id="harga" class="form-control">
                        @error('harga')
                <small class="text-danger">{{ $message}}</small>
                @enderror
                </div>
                <div class="my-2 d-flex justify-content-end">
                    <button class="btn btn-primary">Simpan Data</button>
                </div>
            </form>
        </div>
    </div>