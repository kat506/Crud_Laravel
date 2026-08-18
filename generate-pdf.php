<?php

require __DIR__ . '/vendor/autoload.php';

use Dompdf\Dompdf;
use Dompdf\Options;
use Illuminate\Support\Str;

// Boot Laravel to use its built-in helpers (specifically Str::markdown)
$app = require_once __DIR__ . '/bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

$markdownPath = 'C:/Users/HP/.gemini/antigravity/brain/f01b1fa6-8c9b-462e-9f85-8de6c0460a93/manual_crud_laravel.md';
if (!file_exists($markdownPath)) {
    die("Error: El archivo Markdown no existe en: " . $markdownPath . "\n");
}

$markdownContent = file_get_contents($markdownPath);

// Convert standard markdown image to base64 inline URI for PDF embedding
$imagePath = 'C:/Users/HP/.gemini/antigravity/brain/f01b1fa6-8c9b-462e-9f85-8de6c0460a93/dashboard_mockup_1786554292659.png';
if (file_exists($imagePath)) {
    $imageData = base64_encode(file_get_contents($imagePath));
    $base64Uri = 'data:image/png;base64,' . $imageData;
    // Replace the filepath with base64 URI
    $markdownContent = str_replace($imagePath, $base64Uri, $markdownContent);
}

// Convert markdown to HTML using Laravel's wrapper of league/commonmark
$htmlContent = Str::markdown($markdownContent);

// Build structured HTML with professional styling for printing
$styledHtml = '
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="utf-8">
    <title>Manual CRUD Laravel</title>
    <style>
        @page {
            margin: 1.8cm 1.5cm;
        }
        body {
            font-family: "Helvetica Neue", Helvetica, Arial, sans-serif;
            font-size: 10pt;
            line-height: 1.5;
            color: #1e293b;
        }
        h1 {
            font-size: 20pt;
            color: #0f172a;
            border-bottom: 2px solid #6366f1;
            padding-bottom: 8px;
            margin-top: 0;
            margin-bottom: 20px;
        }
        h2 {
            font-size: 14pt;
            color: #1e3a8a;
            border-bottom: 1px solid #cbd5e1;
            padding-bottom: 4px;
            margin-top: 25px;
            margin-bottom: 12px;
            page-break-after: avoid;
        }
        h3 {
            font-size: 11pt;
            color: #4f46e5;
            margin-top: 15px;
            margin-bottom: 8px;
            page-break-after: avoid;
        }
        p {
            margin-top: 0;
            margin-bottom: 10px;
            text-align: justify;
        }
        code {
            font-family: "Courier New", Courier, monospace;
            background-color: #f1f5f9;
            color: #0f172a;
            padding: 2px 4px;
            border-radius: 4px;
            font-size: 8.5pt;
        }
        pre {
            background-color: #f8fafc;
            border: 1px solid #e2e8f0;
            border-radius: 6px;
            padding: 10px;
            overflow: auto;
            margin-top: 0;
            margin-bottom: 12px;
            page-break-inside: avoid;
        }
        pre code {
            background-color: transparent;
            padding: 0;
            border-radius: 0;
            font-size: 8pt;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 10px;
            margin-bottom: 15px;
            page-break-inside: avoid;
        }
        th, td {
            border: 1px solid #cbd5e1;
            padding: 6px 8px;
            font-size: 8.5pt;
            text-align: left;
        }
        th {
            background-color: #f1f5f9;
            font-weight: bold;
            color: #0f172a;
        }
        tr:nth-child(even) {
            background-color: #f8fafc;
        }
        ul, ol {
            margin-top: 0;
            margin-bottom: 10px;
            padding-left: 15px;
        }
        li {
            margin-bottom: 4px;
        }
        blockquote {
            margin: 10px 0;
            padding: 8px 12px;
            background-color: #eff6ff;
            border-left: 4px solid #3b82f6;
            color: #1e3a8a;
            page-break-inside: avoid;
        }
        blockquote p {
            margin-bottom: 0;
        }
        img {
            max-width: 100%;
            height: auto;
            margin: 15px 0;
            border: 1px solid #e2e8f0;
            border-radius: 8px;
            display: block;
        }
        .page-break {
            page-break-after: always;
        }
        .footer {
            position: fixed;
            bottom: -1cm;
            left: 0;
            right: 0;
            height: 0.8cm;
            font-size: 8pt;
            color: #64748b;
            text-align: center;
            border-top: 1px solid #e2e8f0;
            padding-top: 4px;
        }
    </style>
</head>
<body>
    <div class="footer">
        Manual Técnico de Laravel CRUD - StockMaster Pro - Página {PAGE_NUM} de {PAGE_COUNT}
    </div>
    
    <div class="content">
        ' . $htmlContent . '
    </div>
</body>
</html>
';

// Setup PDF options
$options = new Options();
$options->set('isHtml5ParserEnabled', true);
$options->set('isRemoteEnabled', true);

// Initialize Dompdf
$dompdf = new Dompdf($options);
$dompdf->loadHtml($styledHtml);
$dompdf->setPaper('A4', 'portrait');

// Render PDF
$dompdf->render();

// Save generated PDF to the workspace
$outputPath = __DIR__ . '/Manual_CRUD_Laravel_Paso_A_Paso.pdf';
file_put_contents($outputPath, $dompdf->output());

echo "ÉXITO: PDF generado exitosamente en: " . $outputPath . "\n";
