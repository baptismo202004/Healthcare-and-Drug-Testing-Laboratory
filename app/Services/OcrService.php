<?php

namespace App\Services;

use thiagoalessio\TesseractOCR\TesseractOCR;

class OcrService
{
    public function getTextFromImage(string $imagePath): string
    {
        try {
            $tesseract = new TesseractOCR($imagePath);
            $executablePath = config('services.tesseract.executable');

            if ($executablePath) {
                $tesseract->executable($executablePath);
            }

            return $tesseract->run();
        } catch (\Exception $e) {
            // Log the error and return an empty string
            logger()->error('OCR processing failed: ' . $e->getMessage());
            return '';
        }
    }
}
