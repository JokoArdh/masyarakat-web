@extends('layouts.admin')
@section('title', 'Update Status')
@section('content')

                    <a href="{{ route('admin.report.index') }}" class="btn btn-danger mb-3">Kembali</a>


                    <!-- DataTales Example -->
                    <div class="card shadow mb-4">
                        <div class="card-header py-3">
                            <h6 class="m-0 font-weight-bold text-primary">Tambah Progress Laporan : <code>{{ $report->code }}</code></h6>
                        </div>
                        <div class="card-body">
                            <form action="{{ route('admin.status.store') }}" method="POST" enctype="multipart/form-data">
                                @csrf
                                <input type="hidden" name="report_id" value="{{ $report->id }}">
                                
                                <div class="form-group">
                                    <label for="tanggal">Bukti</label>
                                    <input type="file" class="form-control @error('image') is-invalid @enderror" id="image" name="image">
                                    @error('image')
                                    <div class="invalid-feedback">
                                        {{ $message }}
                                    </div>
                                @enderror
                                </div>
                                
                                 <div class="form-group">
                                    <label for="status">Status</label>
                                    <select name="status" class="form-control @error('status') is-invalid @enderror">
                                        
                                            <option value="delivered" @if (old('status') == 'delivered') selected @endif>Delivered</option>
                                            <option value="in_progress" @if (old('status') == 'in_progress') selected @endif>In Progress</option>
                                            <option value="resolved" @if (old('status') == 'resolved') selected @endif>Resolved</option>
                                            <option value="reject" @if (old('status') == 'reject') selected @endif>Reject</option>
                                       
                                    </select>
                                    @error('report_category_id')
                                        <div class="invalid-feedback">
                                            {{ $message }}
                                        </div>
                                    @enderror
                                </div>
                                <div class="form-group">
                                    <label for="judul">Keterangan</label>
                                    <textarea type="text" class="form-control @error('description') is-invalid @enderror" name="description" value="{{ old('description') }}" rows="5">
                                        {{ old('description') }}
                                    </textarea>
                                    @error('description')
                                        <div class="invalid-feedback">
                                            {{ $message }}
                                        </div>
                                    @enderror
                                </div>
                                <button type="submit" class="btn btn-primary">Add Data</button>
                            </form>
                        </div>
                    </div>

@endsection