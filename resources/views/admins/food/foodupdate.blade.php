@extends('admins.layout.app')
@section('content')
    <main class="page-content">
        <!--breadcrumb-->
        <div class="page-breadcrumb d-none d-sm-flex align-items-center mb-3">
            <div class="breadcrumb-title pe-3">Food</div>
            <div class="ps-3">
                <nav aria-label="breadcrumb">
                    <ol class="breadcrumb mb-0 p-0">
                        <li class="breadcrumb-item"><a href="javascript:;"><i class="bx bx-home-alt"></i></a>
                        </li>
                        <li class="breadcrumb-item"><a href="javascript:;">Daftar Food</a></li>
                        <li class="breadcrumb-item active" aria-current="page">Tambah Food</li>
                    </ol>
                </nav>
            </div>
        </div>
        <!--end breadcrumb-->
        <h6 class="mb-0 text-uppercase">Tambah Food</h6>
        <hr/>
        <div class="card">
            <div class="card-body">
                    <form action="{{ route('admin-foods.update', $food->id) }}" method="POST" enctype="multipart/form-data">
                    @csrf
                    @method('PUT')

                    <div class="form-group mb-3">
                        <label class="font-weight-bold">GAMBAR</label>
                        <input type="file" name="gambar" class="form-control @error('gambar') is invalid @enderror">
                    
                        @error('gambar')
                            <div class="alert alert-danger mt-2">
                                {{ $message }}
                            </div>
                        @enderror
                    </div>

                    <div class="form-group mb-3">
                        <label class="font-weight-bold">NAMA</label>
                        <input type="text" name="nama" class="form-control @error('nama') is invalid @enderror"
                        value="{{ old('nama', $food->nama) }}" placeholder="Masukkan Nama Food">
                    
                        @error('nama')
                            <div class="alert alert-danger mt-2">
                                {{ $message }}
                            </div>
                        @enderror
                    </div>

                    <div class="form-group mb-3">
                        <label class="font-weight-bold">KATEGORI</label>
                        <select name="kategori" class="form-control @error('kategori') is-invalid @enderror">
                            <option value="">-- Pilih Kategori --</option>
                            <option value="popcorn" {{ old('kategori') == 'popcorn' ? 'selected' : '' }}>
                                Popcorn
                            </option>
                            <option value="bakery" {{ old('kategori') == 'bakery' ? 'selected' : '' }}>
                                Bakery
                            </option>
                            <option value="drink" {{ old('kategori') == 'drink' ? 'selected' : '' }}>
                                Drink
                            </option>
                        </select>

                        @error('kategori')
                        <div class="alert alert-danger mt-2">
                            {{ $message }}
                        </div>
                        @enderror
                    </div>

                    <div class="form-group mb-3">
                        <label class="font-weight-bold">HARGA</label>
                        <input type="number" name="harga" class="form-control @error('harga') is invalid @enderror"
                        value="{{ old('harga', $food->harga) }}">
                    
                        @error('harga')
                            <div class="alert alert-danger mt-2">
                                {{ $message }}
                            </div>
                        @enderror
                    </div>

                    <div class="form-group mb-3">
                        <label class="font-weight-bold">STOK</label>
                        <input type="number" name="stok" class="form-control @error('stok') is invalid @enderror"
                        value="{{ old('stok', $food->stok) }}">
                    
                        @error('stok')
                            <div class="alert alert-danger mt-2">
                                {{ $message }}
                            </div>
                        @enderror
                    </div>

                    <button type="submit" class="btn btn-md btn-primary me-3">SIMPAN</button>
                    <button type="reset" class="btn btn-md btn-warning">RESET</button>
                </form>
            </div>
        </div>
    </main>
@endsection