<?php

namespace App\Interfaces;

interface ReportRepositoryInterface
{
    public function getAllReports();

    public function getLatestReports();

    public function findReportById($id);
    
    public function getReportByCode(string $code);

    public function getReportByCategoryId(string $category);

    public function createReport(array $data);

    public function updateReport(array $data, $id);

    public function deleteReport($id);
}