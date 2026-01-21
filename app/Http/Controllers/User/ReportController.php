<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use App\Interfaces\ReportRepositoryInterface;
use Illuminate\Http\Request;

class ReportController extends Controller
{
    //
    private ReportRepositoryInterface $reportRepository;

    public function __construct(ReportRepositoryInterface $reportRepository)
    {
        $this->reportRepository = $reportRepository;
    }

    public function index(Request $request){

        if($request->category){
            $reports = $this->reportRepository->getReportByCategoryId($request->category);
        }else{
            $reports = $this->reportRepository->getAllReports();
        }
    
        return view('pages.app.report.index', compact('reports'));
    }
    
    public function show($code){
        $report = $this->reportRepository->getReportByCode($code);

        return view('pages.app.report.show', compact('report'));
    }

    public function take()
    {
        return view('pages.app.report.take');
    }
    public function preview()
    {
        return view('pages.app.report.preview');
    }
}
