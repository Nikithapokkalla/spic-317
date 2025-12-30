<?php

class ReportController
{
    public function uploadLabReport()
    {
        if (!isset($_FILES['lab_report'])) {
            echo json_encode([
                "status" => "error",
                "message" => "No file received"
            ]);
            return;
        }

        $uploadDir = __DIR__ . "/../../uploads/lab_reports/";

        if (!is_dir($uploadDir)) {
            mkdir($uploadDir, 0777, true);
        }

        $fileName = time() . "_" . basename($_FILES['lab_report']['name']);
        $targetFile = $uploadDir . $fileName;

        if (move_uploaded_file($_FILES['lab_report']['tmp_name'], $targetFile)) {
            echo json_encode([
                "status" => "success",
                "file" => $fileName
            ]);
        } else {
            echo json_encode([
                "status" => "error",
                "message" => "Upload failed"
            ]);
        }
    }
}
