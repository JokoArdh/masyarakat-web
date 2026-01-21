@extends('layouts.admin')
@section('title', 'Report')
@section('content')

                    <a href="{{ route('admin.report.create') }}" class="btn btn-info mb-3">Tambah data</a>


                      <div class="card shadow mb-4">
                        <div class="card-header py-3">
                            <h6 class="m-0 font-weight-bold text-primary">Data Reports</h6>
                        </div>
                        <div class="card-body">
                            <div class="table-responsive">
                                <table class="table table-bordered" id="dataTable" width="100%" cellspacing="0">
                                    <thead>
                                        <tr>
                                            <th>No</th>
                                            <th>Kode Laporn</th>
                                            <th>Pelapor</th>
                                            <th>Kategori</th>
                                            <th>Judul</th>
                                            <th>Bukti Lapor</th>
                                            <th>Aksi</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                         @foreach ($reports as $item)

                                    <tr>
                                        <td>{{ $loop->iteration }}</td>
                                        <td>{{ $item->code }}</td>
                                        <td>{{ $item->resident->user->name }}</td>
                                        <td>{{ $item->reportCategory->name }}</td>
                                        <td>{{ $item->title }}</td>
                                        <td><img src="{{ asset('storage/' . $item->image) }}" alt="Avatar" width="50"></td>
                                        <td>
                                            <a href="{{ route('admin.report.edit', $item->id) }}" class="btn btn-primary btn-sm">Edit</a>
                                            <a href="{{ route('admin.report.show', $item->id) }}" class="btn btn-info">Show</a>
                                            <form action="{{ route('admin.report.destroy', $item->id) }}" method="POST" class="d-inline">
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