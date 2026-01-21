@extends('layouts.admin')
@section('title', 'Edit Status')
@section('content')

 <a href="{{ route('admin.report.show', $status->report->id) }}" class="btn btn-danger mb-3">Kembali</a>


                    <!-- DataTales Example -->
                    <div class="card shadow mb-4">
                        <div class="card-header py-3">
                            <h6 class="m-0 font-weight-bold text-primary">Edit Status {{ $status->report->code }}</h6>
                        </div>
                        <div class="card-body">
                            <form action="{{ route('admin.status.update', $status->id) }}" method="POST" enctype="multipart/form-data">
                                @csrf
                                @method('PUT')
                                <input type="hidden" name="report_id" value="{{ $status->report_id }}">
                                 <div class="form-group">
                                    <label for="tanggal">Bukti</label>
                                    @if ($status->image)
                                        <img src="{{ asset('storage/'. $status->image) }}" alt="image" width="50">
                                        <br>
                                    @endif
                                    <input type="file" class="form-control" id="image" name="image">
                
                                </div>
                                
                                 <div class="form-group">
                                    <label for="status">Status</label>
                                    <select name="status" class="form-control">
                                        
                                            <option value="delivered" @if (old('status', $status->status ) == 'delivered') selected @endif>Delivered</option>
                                            <option value="in_progress" @if (old('status',  $status->status ) == 'in_progress') selected @endif>In Progress</option>
                                            <option value="resolved" @if (old('status',  $status->status ) == 'resolved') selected @endif>Resolved</option>
                                            <option value="reject" @if (old('status',  $status->status ) == 'reject') selected @endif>Reject</option>
                                       
                                    </select>
                                </div>
                                <div class="form-group">
                                    <label for="judul">Keterangan</label>
                                    <textarea type="text" class="form-control" name="description" value="{{ old('description', $status->description ) }}" rows="5">{{ old('description', $status->description) }}
                                    </textarea>
                                </div>
                                
                                <button type="submit" class="btn btn-primary">Update</button>
                            </form>
                        </div>
                    </div>

@endsection