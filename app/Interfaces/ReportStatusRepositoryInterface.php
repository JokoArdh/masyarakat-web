<?php

namespace App\Interfaces;

interface ReportStatusRepositoryInterface
{
    public function getAllReportStatus();

    public function findReportStatusById($id);

    public function createReportStatus(array $data);

    public function updateReportStatus(array $data, $id);

    public function deleteReportStatus($id);
}