<?php

namespace App\Repositories;
use App\Interfaces\ReportStatusRepositoryInterface;
use App\Models\ReportStatus;

class ReportStatusRepository implements ReportStatusRepositoryInterface
{
    public function getAllReportStatus()
    {
        return ReportStatus::all();
    }

    public function findReportStatusById($id)
    {
        return ReportStatus::where('id', $id)->first();
    }

    public function createReportStatus(array $data)
    {
        return ReportStatus::create($data);
    }

    public function updateReportStatus(array $data, $id)
    {
        $report = $this->findReportStatusById($id);
        return $report->update($data);
    }

    public function deleteReportStatus($id)
    {
        $report = $this->findReportStatusById($id);
        return $report->delete();
    }
}