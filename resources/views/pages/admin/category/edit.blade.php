@extends('layouts.admin')
@section('title', 'Edit Category')
@section('content')

 <a href="{{ route('admin.category.index') }}" class="btn btn-danger mb-3">Kembali</a>


                    <!-- DataTales Example -->
                    <div class="card shadow mb-4">
                        <div class="card-header py-3">
                            <h6 class="m-0 font-weight-bold text-primary">Edit Data</h6>
                        </div>
                        <div class="card-body">
                            <form action="{{ route('admin.category.update', $category->id) }}" method="POST" enctype="multipart/form-data">
                                @csrf
                                @method('PUT')
                                <div class="form-group">
                                    <label for="judul">Name</label>
                                    <input type="text" class="form-control" id="name" name="name" value="{{ old('name', $category->name) }}">
    
                                </div>
                                <div class="form-group">
                                    <p>Current Image:</p>
                                    <img src="{{ asset('storage/' . $category->image) }}" alt="Current Image" width="80" class="mb-3">
                                    <br>
                                    <label for="icon">Foto</label>
                                    <input type="file" class="form-control" id="image" name="image">
                                </div>
                                <button type="submit" class="btn btn-primary">Update</button>
                            </form>
                        </div>
                    </div>

@endsection