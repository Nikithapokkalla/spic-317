<?php

class DiagnosticsController
{
    public function uploadLabReport()
    {
        if (!isset($_FILES['lab_report'])) {
            return [
                'status' => 'error',
                'message' => 'No file received'
            ];
        }

        $file = $_FILES['lab_report'];

        if ($file['error'] !== UPLOAD_ERR_OK) {
            return [
                'status' => 'error',
                'message' => 'Upload error'
            ];
        }

        $uploadDir = __DIR__ . '/../../uploads/lab_reports/';

        if (!is_dir($uploadDir)) {
            mkdir($uploadDir, 0777, true);
        }

        $fileName = time() . '_' . basename($file['name']);
        $targetPath = $uploadDir . $fileName;

        if (move_uploaded_file($file['tmp_name'], $targetPath)) {
            return [
                'status' => 'success',
                'message' => 'Lab report uploaded successfully',
                'file' => 'uploads/lab_reports/' . $fileName
            ];
        }

        return [
            'status' => 'error',
            'message' => 'Failed to move uploaded file'
        ];
    }
}
