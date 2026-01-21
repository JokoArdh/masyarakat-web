<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreReportStatusRequest;
use App\Http\Requests\UpdateReportStatusRequest;
use App\Interfaces\ReportRepositoryInterface;
use App\Interfaces\ReportStatusRepositoryInterface;
use Illuminate\Http\Request;

use RealRashid\SweetAlert\Facades\Alert as Swal;


class ReportStatrusController extends Controller
{
    private ReportStatusRepositoryInterface $reportStatusRepository;
    private ReportRepositoryInterface $reportRepository; // ini ada hubungan dengan report ( relasi report status dengan report)

    public function __construct(ReportStatusRepositoryInterface $reportStatusRepository, ReportRepositoryInterface $reportRepository)
    {
        $this->reportStatusRepository = $reportStatusRepository;
        $this->reportRepository = $reportRepository;
    }
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create($reportId) //reportID diambil dari route create di resportstatus
    {
        $report = $this->reportRepository->findReportById($reportId);
        return view('pages.admin.status.create', compact('report'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(StoreReportStatusRequest $request)
    {
       $data = $request->validated();

        //pengkodisian gambar tidak wajib
        if($request->image){
             $data['image'] = $request->file('image')->store('assets/status/image', 'public');
        }
        $this->reportStatusRepository->createReportStatus($data);

        Swal::success('Success', 'Report Status Create Successfully.')->timerProgressBar();
        return redirect()->route('admin.report.show', $request->report_id);
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        $status = $this->reportStatusRepository->findReportStatusById($id);
        return view('pages.admin.status.edit', compact('status'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(UpdateReportStatusRequest $request, string $id)
    {
        $data = $request->validated();

        //pengkodisian gambar tidak wajib
        if($request->image){
             $data['image'] = $request->file('image')->store('assets/status/image', 'public');
        }
        $this->reportStatusRepository->updateReportStatus($data, $id);

        Swal::success('Success', 'Report Status has Updated.')->timerProgressBar();
        return redirect()->route('admin.report.show', $request->report_id);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $status = $this->reportStatusRepository->findReportStatusById($id); //ini ada hub dengan returnvie show edit id ke berapa $status->report_id\
        $this->reportStatusRepository->deleteReportStatus($id);

         Swal::success('Success', 'Report Status Deleted.')->timerProgressBar();
         return redirect()->route('admin.report.show', $status->report_id);

    }
}
