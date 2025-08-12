@extends('layouts.app_modern',['title'=>'Tambah Data Pasien'])
@section('content')
<div class="card">
    <h5 class="card-header">Edit Data Poli</h5> 
    <div class="card-body">
<form action="/poli/" method="POST" enctype="multipart/form-data"> 
@csrf 
<div class="form-group mt-1 mb-3"> 
    <label for="nama">Nomor Poli</label> 
    <input type="text" class="form-control @error('no_poli') is-invalid @enderror" id="no_poli" 
    name="no_poli" value="{{ old('no_poli') ?? $poli->no_poli }}"> 
    <span class="text-danger">{{ $errors->first('no_poli') }}</span> 
    </div> 
<div class="form-group mt-1 mb-3"> 
<label for="nama">Nama Poli</label> 
<input type="text" class="form-control @error('nama') is-invalid @enderror" id="nama" 
name="nama" value="{{ old('nama') ?? $poli->nama}}"> 
<span class="text-danger">{{ $errors->first('nama') }}</span> 
</div> 
<div class="form-group mt-1 mb-3"> 
<label for="biaya">Biaya</label> 
<input type="number" class="form-control @error('biaya') is-invalid @enderror" id="biaya" 
name="biaya" value="{{ old('biaya')  ?? $poli->biaya }}"> 
<span class="text-danger">{{ $errors->first('biaya') }}</span> 
</div> 
                <div class="form-group mt-1 mb-3"> 
                    <label for="alamat">Keterangan</label> 
                    <input type="text" class="form-control @error('keterangan') is-invalid @enderror" id="keterangan" 
                        name="keterangan" value="{{ old('keterangan')  ?? $poli->keterangan }}"> 
                    <span class="text-danger">{{ $errors->first('keterangan') }}</span> 
                </div> 
                <button type="submit" class="btn btn-primary">EDIT</button> 
            </form>
    </div>
</div>
    
@endsection
