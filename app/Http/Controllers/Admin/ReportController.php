<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\ReportRequest;
use App\Http\Requests\UpdateReportRequest;
use App\Interfaces\ReportCategoryRepositoryInterface;
use App\Interfaces\ReportRepositoryInterface;
use App\Interfaces\ResidentRepositoryInterface;
use Illuminate\Http\Request;
use RealRashid\SweetAlert\Facades\Alert as Swal;

class ReportController extends Controller
{
    private ReportRepositoryInterface $reportRepository;
    //relasi ke category
    private ReportCategoryRepositoryInterface $reportCategory;
    //relasi ke residents
    private ResidentRepositoryInterface $residentRepository;

    public function __construct(
        ReportRepositoryInterface $reportRepository,
        ReportCategoryRepositoryInterface $reportCategory,
        ResidentRepositoryInterface $residentRepository
        )
    {
        $this->reportRepository = $reportRepository;
        $this->reportCategory = $reportCategory;
        $this->residentRepository = $residentRepository;
    }
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $reports = $this->reportRepository->getAllReports();
        return view('pages.admin.report.index', compact('reports'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //adda beberapa parameter elasi ygharus dicantumkan
        $residents = $this->residentRepository->getAllResidents();
        $categories = $this->reportCategory->getAllReportCategories();
        return view('pages.admin.report.create', compact('residents', 'categories'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(ReportRequest $request)
    {
        $data = $request->validated();

        $data['code'] = 'BWALAPOR' . mt_rand(1000, 9999);
        $data['image'] = $request->file('image')->store('assets/report/image', 'public');
        $this->reportRepository->createReport($data);

        Swal::success('Success', 'Report created successfully.')->timerProgressBar();
        return redirect()->route('admin.report.index');
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        $report = $this->reportRepository->findReportById($id);

        return view('pages.admin.report.show', compact('report'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        $report = $this->reportRepository->findReportById($id);
        $residents = $this->residentRepository->getAllResidents();
        $categories = $this->reportCategory->getAllReportCategories();

        return view('pages.admin.report.edit', compact('report', 'residents', 'categories'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(UpdateReportRequest $request, string $id)
    {
        $data = $request->validated();

        if($request->image){
            $data['image'] = $request->file('image')->store('assets/report/image', 'public');
        }
        $this->reportRepository->updateReport($data, $id);

        Swal::success('Success', 'Report updated successfully.')->timerProgressBar();
        return redirect()->route('admin.report.index');   
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
         $this->reportRepository->deleteReport($id);

        //alert
        Swal::success('Success', 'Report deleted successfully.')->timerProgressBar();
        return redirect()->route('admin.report.index');
    }
}
