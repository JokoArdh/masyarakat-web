@extends('layouts.admin')
@section('title', 'Category')
@section('content')

                    <a href="{{ route('admin.category.create') }}" class="btn btn-info mb-3">Tambah data</a>


                      <div class="card shadow mb-4">
                        <div class="card-header py-3">
                            <h6 class="m-0 font-weight-bold text-primary">List Categories</h6>
                        </div>
                        <div class="card-body">
                            <div class="table-responsive">
                                <table class="table table-bordered" id="dataTable" width="100%" cellspacing="0">
                                    <thead>
                                        <tr>
                                            <th>No</th>
                                            <th>Name</th>
                                            <th>Icon</th>
                                            <th>Aksi</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                         @foreach ($categories as $item)

                                    <tr>
                                        <td>{{ $loop->iteration }}</td>
                                        <td>{{ $item->name }}</td>
                                        <td><img src="{{ asset('storage/' . $item->image) }}" alt="Avatar" width="50"></td>
                                        <td>
                                            <a href="{{ route('admin.category.edit', $item->id) }}" class="btn btn-primary btn-sm">Edit</a>
                                            <a href="{{ route('admin.category.show', $item->id) }}" class="btn btn-info">Show</a>
                                            <form action="{{ route('admin.category.destroy', $item->id) }}" method="POST" class="d-inline">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="btn btn-danger btn-sm"
                                                    onclick="return confirm('Are you sure?')">Delete</button>
                                            </form>
                                        </td>
                                    </tr>
                                        
                                    @endforeach
                                        
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>


@endsection