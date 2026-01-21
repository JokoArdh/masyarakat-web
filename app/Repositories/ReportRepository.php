<?php

namespace App\Repositories;
use App\Interfaces\ReportRepositoryInterface;
use App\Models\Report; 
use App\Models\ReportCategory;

class ReportRepository implements ReportRepositoryInterface
{
    public function getAllReports()
    {
        return Report::all();
    }

    public function getLatestReports()
    {
        return Report::latest()->take(5)->get();
    }

    public function findReportById($id)
    {
        return Report::where('id', $id)->first();
    }

    //report fontend show
    public function getReportByCode(string $code)
    {
        return Report::where('code', $code)->first();
    }

    //filter report by category
    //this method is used in frontend to filter report by category
    public function getReportByCategoryId(string $category)
    {
        $categoryModel = ReportCategory::where('name', $category)->first();

        if ($categoryModel) {
            return Report::where('report_category_id', $categoryModel->id)->get();
        }
        // Return an empty collection if category not found
        return collect();
    }

    public function createReport(array $data)
    {
        return Report::create($data);
    }

    public function updateReport(array $data, $id)
    {
        $report = $this->findReportById($id);
        return $report->update($data);
    }

    public function deleteReport($id)
    {
        $report = $this->findReportById($id);
        return $report->delete();
    }
}