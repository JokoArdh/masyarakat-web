@extends('layouts.admin')
@section('title', 'Single data')
@section('content')


                    <!-- Page Heading -->
                    <a href="{{ route('admin.category.index') }}" class="btn btn-danger mb-3">Kembali</a>


                    <!-- DataTales Example -->
                    <div class="card shadow mb-4">
                        <div class="card-header py-3">
                            <h6 class="m-0 font-weight-bold text-primary">Detail</h6>
                        </div>
                        <div class="card-body">
                            <table class="table table-bordered">
                                <tr>
                                    <td>Nama</td>
                                    <td>{{ $category->name }}</td>
                                </tr>
                                <tr>
                                    <td>Icon</td>
                                    <td>
                                        <img src="{{ asset('storage/' . $category->image) }}" width="80">
                                    </td>
                                </tr>
                            </table>
                        </div>
                    </div>

    
@endsection