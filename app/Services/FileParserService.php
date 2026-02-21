<?php

namespace App\Services;

class FileParserService
{
    /**
     * Parse file and return content
     * Supports: .txt, .docx, .pdf (jika library tersedia)
     * Falls back to treating as text if parsing fails
     */
    public static function parseFile($filePath)
    {
        if (!file_exists($filePath)) {
            throw new \Exception("File tidak ditemukan: $filePath");
        }

        if (!is_readable($filePath)) {
            throw new \Exception("File tidak dapat dibaca: $filePath");
        }

        $extension = strtolower(pathinfo($filePath, PATHINFO_EXTENSION));

        try {
            return match($extension) {
                'txt' => self::parseTxt($filePath),
                'docx' => self::parseDocxSafe($filePath),
                'pdf' => self::parsePdfSafe($filePath),
                default => throw new \Exception("Tipe file tidak didukung: .$extension"),
            };
        } catch (\Exception $e) {
            \Log::warning("Parsing dengan extension $extension gagal", [
                'error' => $e->getMessage(),
                'file' => $filePath
            ]);
            
            // Fallback: try to read as plain text
            try {
                return self::parseTxt($filePath);
            } catch (\Exception $fallbackError) {
                throw new \Exception("Gagal parse file: " . $e->getMessage());
            }
        }
    }

    /**
     * Parse plain text file
     */
    private static function parseTxt($filePath)
    {
        return file_get_contents($filePath);
    }

    /**
     * Parse DOCX file safely
     */
    private static function parseDocxSafe($filePath)
    {
        try {
            return self::parseDocx($filePath);
        } catch (\Exception $e) {
            throw new \Exception("Parse DOCX gagal: " . $e->getMessage());
        }
    }

    /**
     * Parse DOCX file
     */
    private static function parseDocx($filePath)
    {
        try {
            $zip = new \ZipArchive();
            
            // Use realpath to get absolute path
            $realPath = realpath($filePath);
            if (!$realPath) {
                throw new \Exception("Path tidak valid: $filePath");
            }

            // Check if file exists and is readable
            if (!file_exists($realPath) || !is_readable($realPath)) {
                throw new \Exception("File tidak dapat dibaca: $realPath");
            }

            $result = $zip->open($realPath);
            
            if ($result !== true) {
                $errorMsg = match($result) {
                    \ZipArchive::ER_NOZIP => "File bukan ZIP yang valid (bukan DOCX valid)",
                    \ZipArchive::ER_INCONS => "Struktur ZIP tidak konsisten",
                    \ZipArchive::ER_MEMORY => "Memory tidak cukup",
                    default => "Gagal membuka file DOCX (Error code: {$result})"
                };
                throw new \Exception($errorMsg);
            }

            // Extract document.xml from DOCX
            $xmlData = $zip->getFromName('word/document.xml');
            
            if ($xmlData === false) {
                $zip->close();
                throw new \Exception("File DOCX tidak memiliki struktur yang valid (word/document.xml tidak ditemukan)");
            }

            // Close zip sebelum menutup function
            if (!$zip->close()) {
                throw new \Exception("Gagal menutup file DOCX");
            }

            // Parse XML and extract text safely
            if (empty($xmlData)) {
                throw new \Exception("Konten DOCX kosong");
            }

            $content = self::extractTextFromDocxXml($xmlData);
            
            if (empty(trim($content))) {
                throw new \Exception("File DOCX kosong atau tidak memiliki teks");
            }

            return $content;
            
        } catch (\Exception $e) {
            throw $e;
        }
    }

    /**
     * Extract text from DOCX XML
     */
    private static function extractTextFromDocxXml($xmlData)
    {
        $content = '';
        
        if (empty($xmlData)) {
            throw new \Exception("XML data kosong");
        }

        try {
            // Suppress XML errors during parsing
            libxml_use_internal_errors(true);
            
            // Check if XML valid before parsing
            if (!self::isValidXml($xmlData)) {
                libxml_clear_errors();
                throw new \Exception("XML data tidak valid");
            }
            
            $xml = new \SimpleXMLElement($xmlData, LIBXML_NOCDATA);
            
            libxml_clear_errors();
            
            // Register the namespace to use xpath properly
            $xml->registerXPathNamespace('w', 'http://schemas.openxmlformats.org/wordprocessingml/2006/main');
            
            // Use xpath to extract all text elements
            $textElements = $xml->xpath('//w:t');
            
            if (empty($textElements)) {
                throw new \Exception("Tidak ada teks ditemukan dalam document");
            }
            
            $currentParagraph = '';
            $paragraphs = $xml->xpath('//w:p');
            
            foreach ($paragraphs as $paragraph) {
                $paraText = '';
                $texts = $paragraph->xpath('.//w:t');
                
                foreach ($texts as $text) {
                    $paraText .= (string)$text;
                }
                
                if (!empty(trim($paraText))) {
                    $content .= trim($paraText) . "\n";
                }
            }
            
            if (empty(trim($content))) {
                throw new \Exception("File DOCX kosong atau tidak memiliki teks");
            }
            
            return $content;
            
        } catch (\Exception $e) {
            libxml_clear_errors();
            throw new \Exception("Gagal extract text dari DOCX: " . $e->getMessage());
        }
    }
    
    /**
     * Validate if XML is valid
     */
    private static function isValidXml($xmlString)
    {
        try {
            $xml = @simplexml_load_string($xmlString);
            return $xml !== false;
        } catch (\Exception $e) {
            return false;
        }
    }

    /**
     * Parse PDF file safely
     */
    private static function parsePdfSafe($filePath)
    {
        try {
            return self::parsePdf($filePath);
        } catch (\Exception $e) {
            // Jika Smalot\PdfParser tidak ter-install, return warning dan fallback to text
            if (strpos($e->getMessage(), 'Class not found') !== false || 
                strpos($e->getMessage(), 'not found') !== false) {
                \Log::warning('PdfParser library not installed, attempting text fallback for PDF', [
                    'file' => $filePath,
                    'error' => $e->getMessage()
                ]);
                throw new \Exception("Parse PDF gagal: PdfParser library tidak tersedia. Silakan gunakan file TXT atau DOCX.");
            }
            throw new \Exception("Parse PDF gagal: " . $e->getMessage());
        }
    }

    /**
     * Parse PDF file
     */
    private static function parsePdf($filePath)
    {
        // Check if PdfParser is available
        if (!class_exists('Smalot\PdfParser\Parser')) {
            throw new \Exception("Smalot\\PdfParser\\Parser class not found - PdfParser library tidak ter-install");
        }

        try {
            $parser = new \Smalot\PdfParser\Parser();
            $pdf = $parser->parseFile($filePath);
            $pages = $pdf->getPages();
            
            if (empty($pages)) {
                throw new \Exception("PDF tidak memiliki halaman");
            }

            $content = '';
            foreach ($pages as $page) {
                $pageText = $page->getText();
                if (!empty(trim($pageText))) {
                    $content .= trim($pageText) . "\n";
                }
            }

            return !empty($content) ? $content : throw new \Exception("PDF kosong atau tidak memiliki teks");
        } catch (\Exception $e) {
            throw new \Exception("Gagal parse PDF: " . $e->getMessage());
        }
    }

    /**
     * Split content into chapters by detecting chapter markers
     * Detects patterns like "Bagian 1:", "Bab 1:", "Chapter 1:", etc.
     */
    public static function splitByChapterMarkers($content)
    {
        if (empty($content)) {
            return ["Konten cerita kosong atau gagal di-parse dari file."];
        }

        // Clean up content
        $content = trim($content);
        $lines = explode("\n", $content);
        
        // Regex patterns for chapter markers
        // Matches: Bagian X, Bab X, Chapter X, Part X, etc. (case insensitive)
        $chapterPatterns = [
            '/^(bagian|bab|chapter|part|section|pasal|pembab)\s+(\d+|[a-z])\s*[:.-]?\s*(.*)$/i',
            '/^\*{0,3}\s*(bagian|bab|chapter|part|section|pasal|pembab)\s+(\d+|[a-z])\s*[:.-]?\s*(.*)$/i',
        ];
        
        $chapters = [];
        $currentChapter = [];
        $foundMarkers = false;
        
        foreach ($lines as $line) {
            $trimmedLine = trim($line);
            
            // Check if line matches chapter marker pattern
            $isChapterMarker = false;
            $markerMatch = null;
            
            foreach ($chapterPatterns as $pattern) {
                if (preg_match($pattern, $trimmedLine, $matches)) {
                    $isChapterMarker = true;
                    $markerMatch = trim($trimmedLine);
                    $foundMarkers = true;
                    break;
                }
            }
            
            if ($isChapterMarker && !empty($currentChapter)) {
                // Save previous chapter
                $chapterContent = implode("\n", $currentChapter);
                if (!empty(trim($chapterContent))) {
                    $chapters[] = trim($chapterContent);
                }
                $currentChapter = [];
            }
            
            // Add line to current chapter (including markers)
            if (!empty($trimmedLine)) {
                $currentChapter[] = $trimmedLine;
            }
        }
        
        // Add final chapter
        if (!empty($currentChapter)) {
            $chapterContent = implode("\n", $currentChapter);
            if (!empty(trim($chapterContent))) {
                $chapters[] = trim($chapterContent);
            }
        }
        
        // If markers were found and we have chapters, use them
        // Otherwise fall back to paragraph-based splitting
        if ($foundMarkers && !empty($chapters)) {
            return $chapters;
        } else {
            return self::splitIntoChapters($content, 3);
        }
    }

    /**
     * Split content into chapters (paragraphs per page)
     */
    public static function splitIntoChapters($content, $paragraphsPerPage = 3)
    {
        if (empty($content)) {
            // Return a default empty chapter so view doesn't break
            return ["Konten cerita kosong atau gagal di-parse dari file."];
        }

        // Clean up content
        $content = trim($content);
        
        // Split by line breaks and filter empty lines
        $lines = explode("\n", $content);
        
        // Process lines to identify paragraphs (groups of non-empty lines)
        $paragraphs = [];
        $currentParagraph = '';

        foreach ($lines as $line) {
            $trimmedLine = trim($line);
            
            if (empty($trimmedLine)) {
                // Empty line = end of paragraph
                if (!empty($currentParagraph)) {
                    $paragraphs[] = trim($currentParagraph);
                    $currentParagraph = '';
                }
            } else {
                // Add to current paragraph
                if (!empty($currentParagraph)) {
                    $currentParagraph .= " ";
                }
                $currentParagraph .= $trimmedLine;
            }
        }

        // Don't forget the last paragraph
        if (!empty($currentParagraph)) {
            $paragraphs[] = trim($currentParagraph);
        }

        // Remove empty paragraphs
        $paragraphs = array_filter($paragraphs, fn($p) => !empty(trim($p)));
        
        if (empty($paragraphs)) {
            // If no paragraphs found, split by characters or return whole content
            return [substr($content, 0, 5000)] + (strlen($content) > 5000 ? [substr($content, 5000)] : []);
        }

        // Split paragraphs into chapters/pages
        $chapters = [];
        $currentChapter = [];
        $paraCount = 0;

        foreach ($paragraphs as $para) {
            $currentChapter[] = $para;
            $paraCount++;

            if ($paraCount >= $paragraphsPerPage) {
                $chapterContent = implode("\n\n", $currentChapter);
                if (!empty(trim($chapterContent))) {
                    $chapters[] = $chapterContent;
                }
                $currentChapter = [];
                $paraCount = 0;
            }
        }

        // Add remaining paragraphs as final chapter
        if (!empty($currentChapter)) {
            $chapterContent = implode("\n\n", $currentChapter);
            if (!empty(trim($chapterContent))) {
                $chapters[] = $chapterContent;
            }
        }

        // Ensure at least one chapter
        return !empty($chapters) ? $chapters : [implode("\n\n", $paragraphs)];
    }
}
