<?php

namespace App\Services;

use Illuminate\Http\UploadedFile;

class StoryFileParserService
{
    /**
     * Parse story file dan kembalikan array chapters
     * Format: setiap bab dipisah dengan separator seperti "---" atau "===="
     * atau bisa per-file per chapter
     */
    public static function parseFile(UploadedFile $file): array
    {
        $content = file_get_contents($file->getRealPath());
        
        // Clean up content
        $content = mb_convert_encoding($content, 'UTF-8', 'UTF-8');
        
        // Cek format file
        if ($file->getClientOriginalExtension() === 'txt') {
            return self::parseTxtFile($content);
        } elseif ($file->getClientOriginalExtension() === 'docx') {
            return self::parseDocxFile($file);
        } elseif ($file->getClientOriginalExtension() === 'pdf') {
            return self::parsePdfFile($file);
        }
        
        throw new \Exception('File format tidak didukung. Gunakan TXT, DOCX, atau PDF');
    }

    /**
     * Parse TXT file
     * Format: ---BAB 1: Judul Bab---
     *         Konten bab
     *         ---BAB 2: Judul Bab 2---
     *         Konten bab 2
     */
    private static function parseTxtFile(string $content): array
    {
        $chapters = [];
        
        // Split by chapter separator (--- atau ====)
        $parts = preg_split('/^---+.*---+$/m', $content, -1, PREG_SPLIT_NO_EMPTY);
        
        // Extract chapter headers
        preg_match_all('/^---+(.*?)---+$/m', $content, $headers, PREG_PATTERN_ORDER);
        
        $pageNum = 1;
        foreach ($parts as $index => $part) {
            $part = trim($part);
            if (empty($part)) continue;
            
            $chapters[$pageNum] = $part;
            $pageNum++;
        }
        
        if (empty($chapters)) {
            // Jika tidak ada separator, treat seluruh file sebagai satu chapter
            $chapters[1] = trim($content);
        }
        
        return $chapters;
    }

    /**
     * Parse DOCX file
     */
    private static function parseDocxFile(UploadedFile $file): array
    {
        // Untuk DOCX, kita bisa menggunakan library seperti PhpOffice
        // Untuk sekarang, extract text dari docx
        $zip = new \ZipArchive();
        $zip->open($file->getRealPath());
        
        $xml = $zip->getFromName('word/document.xml');
        $zip->close();
        
        // Remove XML tags
        $content = preg_replace('/<[^>]*>/u', ' ', $xml);
        
        // Extract text
        $content = preg_replace('/\s+/u', ' ', $content);
        $content = trim($content);
        
        // Simple parsing - per paragraph
        $chapters = [];
        $paragraphs = explode('  ', $content);
        
        $pageNum = 1;
        $currentContent = '';
        
        foreach ($paragraphs as $para) {
            $para = trim($para);
            if (empty($para)) continue;
            
            $currentContent .= ($currentContent ? "\n\n" : "") . $para;
            
            // Buat chapter setiap ~1000 characters atau ~5 paragraphs
            if (strlen($currentContent) > 1000 || str_word_count($currentContent) > 300) {
                $chapters[$pageNum] = trim($currentContent);
                $currentContent = '';
                $pageNum++;
            }
        }
        
        if (!empty($currentContent)) {
            $chapters[$pageNum] = trim($currentContent);
        }
        
        return $chapters ?? [1 => $content];
    }

    /**
     * Parse PDF file
     */
    private static function parsePdfFile(UploadedFile $file): array
    {
        // Untuk PDF parsing, biasanya perlu library seperti Smalot PDF Parser
        // Untuk sekarang, return error
        throw new \Exception('PDF parsing memerlukan library tambahan. Gunakan TXT atau DOCX');
    }

    /**
     * Validate file
     */
    public static function validateFile(UploadedFile $file): bool
    {
        $maxSize = 5 * 1024 * 1024; // 5MB
        $allowedExtensions = ['txt', 'docx', 'pdf'];
        
        if ($file->getSize() > $maxSize) {
            throw new \Exception('Ukuran file terlalu besar. Maksimal 5MB');
        }
        
        $ext = strtolower($file->getClientOriginalExtension());
        if (!in_array($ext, $allowedExtensions)) {
            throw new \Exception('Format file tidak didukung. Gunakan TXT, DOCX, atau PDF');
        }
        
        return true;
    }
}
