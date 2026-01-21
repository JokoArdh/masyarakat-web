@extends('layouts.app')
@section('title', 'Daftar Pengaduan')
@section('content')
    
     <div class="py-3" id="reports">
            <div class="d-flex justify-content-between align-items-center">
                <p class="text-muted">{{ $reports->count() }} List Pengaduan
                    @if (request()->category)
                        Kategory {{ request()->category }}
                    @endif
                </p>

                <button class="btn btn-filter" type="button">
                    <i class="fa-solid fa-filter me-2"></i>
                    Filter
                </button>

            </div>

            <div class="d-flex flex-column gap-3 mt-3">
                
                @foreach ($reports as $item)
                    <div class="card card-report border-0 shadow-none">
                    <a href="{{ route('report.show', $item->code) }}" class="text-decoration-none text-dark">
                        <div class="card-body p-0">
                            <div class="card-report-image position-relative mb-2">
                                <img src="{{ asset('storage/' . $item->image) }}" alt="image">

                                @if (optional($item->reportStatuses->last())->status  === 'delivered')
                                    <div class="badge-status on-process">Terkirim</div> 
                                @endif
                                @if (optional($item->reportStatuses->last())->status  === 'in_process')
                                    <div class="badge-status on-process">Diproses</div> 
                                @endif
                                @if (optional($item->reportStatuses->last())->status  === 'completed')
                                    <div class="badge-status done">Selesai</div> 
                                @endif
                            </div>

                            <div class="d-flex justify-content-between align-items-end mb-2">
                                <div class="d-flex align-items-center ">
                                    <img src="{{ asset("assets/app/images/icons/MapPin.png") }}" alt="map pin" class="icon me-2">
                                    <p class="text-primary city">
                                        {{ $item->address }}
                                    </p>
                                </div>

                                <p class="text-secondary date">
                                    {{ $item->created_at->format('d M Y H:i') }}
                                </p>
                            </div>

                            <h1 class="card-title">
                                {{ $item->title }}
                            </h1>
                        </div>
                    </a>
                </div>
                @endforeach
            </div>
        </div>

@endsection