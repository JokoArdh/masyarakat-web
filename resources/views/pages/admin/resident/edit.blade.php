@extends('layouts.admin')
@section('title', 'Edit Residents')
@section('content')

 <a href="{{ route('admin.resident.index') }}" class="btn btn-danger mb-3">Kembali</a>


                    <!-- DataTales Example -->
                    <div class="card shadow mb-4">
                        <div class="card-header py-3">
                            <h6 class="m-0 font-weight-bold text-primary">Edit Data</h6>
                        </div>
                        <div class="card-body">
                            <form action="{{ route('admin.resident.update', $resident->id) }}" method="POST" enctype="multipart/form-data">
                                @csrf
                                @method('PUT')
                                <div class="form-group">
                                    <label for="judul">Name</label>
                                    <input type="text" class="form-control" id="name" name="name" value="{{ old('name', $resident->user->name) }}">
    
                                </div>
                                 <div class="form-group">
                                    <label for="judul">E-mail</label>
                                    <input type="text" class="form-control" id="email" name="email" value="{{ old('email', $resident->user->email) }}" readonly>
                                </div>
                                <div class="form-group">
                                    <label for="judul">Password</label>
                                    <input type="password" class="form-control" id="password" name="password">
                                </div>
                                <div class="form-group">
                                    <label for="tanggal">Foto</label>
                                    <input type="file" class="form-control" id="avatar" name="avatar">
                                </div>
                                <button type="submit" class="btn btn-primary">Update</button>
                            </form>
                        </div>
                    </div>

@endsection