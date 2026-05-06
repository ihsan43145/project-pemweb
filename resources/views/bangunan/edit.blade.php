@extends('layouts.app')

@section('content')
<div class="container">
    <div class="card">
        <div class="card-header d-flex justify-content-between align-items-center">
            <h4 class="card-title">Form Data Kosan</h4>
            <a href="{{ route('bangunan.index') }}" class="btn btn-secondary btn-sm">Kembali</a>
        </div>
        
        <div class="card-body">
            {{-- Gunakan method PUT untuk update --}}
            <form action="{{ route('bangunan.update', $bangunan->id) }}" method="POST">
                @csrf
                @method('PUT')
                
                <div class="form-group my-2">
                    <label for="id">ID</label>
                    <input type="text" name="id" id="id" 
                        class="form-control @error('id') is-invalid @enderror" 
                        value="{{ old('id', $bangunan->id) }}" autofocus>
                    @error('id')
                        <small class="text-danger">{{ $message }}</small>
                    @enderror
                </div>

                {{-- Alamat --}}
                <div class="form-group my-2">
                    <label for="alamat">Alamat</label>
                    <input type="text" name="alamat" id="alamat" 
                        class="form-control @error('alamat') is-invalid @enderror" 
                        value="{{ old('alamat', $bangunan->alamat) }}" autofocus>
                    @error('alamat')
                        <small class="text-danger">{{ $message }}</small>
                    @enderror
                </div>

                {{-- Luas Kamar --}}
                <div class="form-group my-2">
                    <label for="luas_kamar">Luas Kamar</label>
                    <input type="text" name="luas_kamar" id="luas_kamar" 
                        class="form-control @error('luas_kamar') is-invalid @enderror" 
                        value="{{ old('luas_kamar', $bangunan->luas_kamar) }}">
                    @error('luas_kamar')
                        <small class="text-danger">{{ $message }}</small>
                    @enderror
                </div>

                {{-- Jenis Kamar --}}
                <div class="form-group my-2">
                    <label for="jenis_kamar">Jenis Kamar</label>
                    <select name="jenis_kamar" id="jenis_kamar" class="form-control @error('jenis_kamar') is-invalid @enderror">
                        @php $currentJK = old('jenis_kamar', $bangunan->jenis_kamar); @endphp
                        <option value="">Pilih Jenis Kamar</option>
                        <option value="laki-laki" {{ $currentJK == 'laki-laki' ? 'selected' : '' }}>Laki - Laki</option>
                        <option value="perempuan" {{ $currentJK == 'perempuan' ? 'selected' : '' }}>Perempuan</option>
                        <option value="campuran" {{ $currentJK == 'campuran' ? 'selected' : '' }}>Campuran</option>
                    </select>
                    @error('jenis_kamar')
                        <small class="text-danger">{{ $message }}</small>
                    @enderror
                </div>

                {{-- Is Full --}}
                <div class="form-group my-2">
                    <label for="is_full">Is Full</label>
                    <input type="text" name="is_full" id="is_full" 
                        class="form-control @error('is_full') is-invalid @enderror" 
                        value="{{ old('is_full', $bangunan->is_full) }}">
                    @error('is_full')
                        <small class="text-danger">{{ $message }}</small>
                    @enderror
                </div>

                {{-- Harga --}}
                <div class="form-group my-2">
                    <label for="harga">Harga</label>
                    <input type="text" name="harga" id="harga" 
                        class="form-control @error('harga') is-invalid @enderror" 
                        value="{{ old('harga', $bangunan->harga) }}">
                    @error('harga')
                        <small class="text-danger">{{ $message }}</small>
                    @enderror
                </div>

                <div class="my-2 d-flex justify-content-end">
                    <button type="submit" class="btn btn-primary">Simpan Perubahan</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection