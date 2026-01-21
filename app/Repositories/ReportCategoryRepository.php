<?php

namespace App\Repositories;
use App\Interfaces\ReportCategoryRepositoryInterface;
use App\Models\ReportCategory;
class ReportCategoryRepository implements ReportCategoryRepositoryInterface
{
    public function getAllReportCategories()
    {
        // Implementation to get all report categories
        return ReportCategory::all();
    }

    public function findReportCategoryById(int $id)
    {
        // Implementation to find a report category by ID
        return ReportCategory::where('id', $id)->first();
    }

    public function createReportCategory(array $data)
    {
        // Implementation to create a new report category
        return ReportCategory::create($data);
    }

    public function updateReportCategory(array $data, int $id)
    {
        // Implementation to update a report category
        $reportCategory = $this->findReportCategoryById($id);

        return $reportCategory->update($data);
    }

    public function deleteReportCategory(int $id)
    {
        // Implementation to delete a report category
        $reportCategory = $this->findReportCategoryById($id);

        return $reportCategory->delete();
    }
}