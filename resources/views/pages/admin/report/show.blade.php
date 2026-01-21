@extends('layouts.admin')
@section('title', 'Single Data')
@section('content')


                    <!-- Page Heading -->
                    <a href="{{ route('admin.report.index') }}" class="btn btn-danger mb-3">Kembali</a>


                    <!-- DataTales Example -->
                    <div class="card shadow mb-4">
                        <div class="card-header py-3">
                            <h6 class="m-0 font-weight-bold text-primary">Details</h6>
                        </div>
                        <div class="card-body">
                            <table class="table table-bordered">
                                <tr>
                                    <td>Kode laporan</td>
                                    <td>{{ $report->code }}</td>
                                </tr>
                                <tr>
                                    <td>Pelapor</td>
                                    <td>{{ $report->resident->user->email }} - {{ $report->resident->user->name }}</td>
                                </tr>
                                 <tr>
                                    <td>Kategori</td>
                                    <td>{{ $report->reportcategory->name }}</td>
                                </tr>
                                 <tr>
                                    <td>Judul laporan</td>
                                    <td>{{ $report->title }}</td>
                                </tr>
                                 <tr>
                                    <td>Deskripsi laporan</td>
                                    <td>{{ $report->description }}</td>
                                </tr>
                                <tr>
                                    <td>Bukti laporan</td>
                                    <td>
                                        <img src="{{ asset('storage/' . $report->image) }}" width="100">
                                    </td>
                                </tr>
                                 <tr>
                                    <td>Latitude</td>
                                    <td>{{ $report->latitude }}</td>
                                </tr>
                                 <tr>
                                    <td>Longitude</td>
                                    <td>{{ $report->longitude }}</td>
                                </tr>
                                <tr>
                                    <td>Map View</td>
                                    <td>
                                        <div id="map" style="height: 300px">

                                        </div>
                                    </td>
                                </tr>
                                 <tr>
                                    <td>Address</td>
                                    <td>{{ $report->address }}</td>
                                </tr>
                            </table>
                        </div>
                    </div>

    
                <div class="card shadow mb-5">
                    <div class="card-header py-3">
                            <h6 class="m-0 font-weight-bold text-primary">Status Laporan</h6>
                        </div>
                        <div class="card-body">
                              <a href="{{ route('admin.status.create', $report->id) }}" class="btn btn-info mb-3">Add Progress</a>

                            <div class="table-responsive">
                                <table class="table table-bordered" id="dataTable" width="100%" cellspacing="0">
                                    <thead>
                                        <tr>
                                            <th>No</th>
                                            <th>Bukti</th>
                                            <th>Status</th>
                                            <th>Deskripsi</th>
                                            <th>Aksi</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                         @foreach ($report->reportStatuses as $status)

                                    <tr>
                                        <td>{{ $loop->iteration }}</td>
                                
                                        <td>
                                            @if ($status->image)
                                                <img src="{{ asset('storage/' . $status->image) }}" alt="Avatar" width="50"> 
                                            @else
                                             -
                                            @endif
                                        </td>
                                        <td>{{ $status->status }}</td>
                                        <td>{{ $status->description }}</td>
                                        <td>
                                            <a href="{{ route('admin.status.edit', $status->id) }}" class="btn btn-primary btn-sm">Edit</a>
                                            <form action="{{ route('admin.status.destroy', $status->id) }}" method="POST" class="d-inline">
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
@section('scripts')
    <script>
        var mymap = L.map('map').setView([{{ $report->latitude }}, {{ $report->longitude }}], 13);
        var maker = L.maker([{{ $report->latitude }}, {{ $report->longitude }}]).addTo(mymap);

        L.tileLayer('https://tile.openstreetmap.org/{z}/{x}/{y}.png', {
            attribution: 'Map data &copy; <a href="https://www.openstreetmap.org/">OpenStreetMap</a> contributors',
            maxZoom: 18,
        }).addTo(mymap);

        maker.bindPopup("<b>Lokasi Laporan</b><br>Berada di {{ $report->address }}").openPopup();
    </script>
@endsection