<?php 

namespace AdminPanel\Controllers;

use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\HttpFoundation\BinaryFileResponse;
use Symfony\Component\HttpFoundation\ResponseHeaderBag;

class DownloadController
{
    public function downloadBulkExampleFile(Request $request)
    {
        $filePath = __DIR__ . '/../../public/downloads/import_artikala.xlsx';

        if (!file_exists($filePath)) {
            return new Response('File not found', 404);
        }

        $response = new BinaryFileResponse($filePath);
        $response->setContentDisposition(ResponseHeaderBag::DISPOSITION_ATTACHMENT, 'import_artikala.xlsx');

        return $response;
    }
}
