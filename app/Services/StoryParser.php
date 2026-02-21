<?php

namespace App\Services;

use SplFileObject;
use ZipArchive;

class StoryParser
{
    /**
     * Parse cerita dari berbagai format file
     */
    public static function parseFile($filePath)
    {
        $extension = strtolower(pathinfo($filePath, PATHINFO_EXTENSION));

        return match ($extension) {
            'txt' => self::parseTxt($filePath),
            'docx' => self::parseDocx($filePath),
            'pdf' => self::parsePdf($filePath),
            default => null,
        };
    }

    /**
     * Parse file TXT
     */
    private static function parseTxt($filePath)
    {
        $content = file_get_contents($filePath);
        return self::cleanAndProcessContent($content);
    }

    /**
     * Parse file DOCX (XML-based)
     */
    private static function parseDocx($filePath)
    {
        try {
            $zip = new ZipArchive();
            if ($zip->open($filePath) !== true) {
                return null;
            }

            $xml = $zip->getFromName('word/document.xml');
            $zip->close();

            if ($xml === false) {
                return null;
            }

            // Extract text from XML
            $xml = simplexml_load_string($xml);
            $xml->registerXPathNamespace('w', 'http://schemas.openxmlformats.org/wordprocessingml/2006/main');
            
            $texts = [];
            foreach ($xml->xpath('.//w:t') as $text) {
                $texts[] = (string) $text;
            }
            
            $content = implode('', $texts);
            return self::cleanAndProcessContent($content);
        } catch (\Exception $e) {
            return null;
        }
    }

    /**
     * Parse file PDF
     * Membutuhkan library PDF extraction
     */
    private static function parsePdf($filePath)
    {
        try {
            // Menggunakan pdfparser jika tersedia, atau return warning
            if (class_exists('Smalot\PdfParser\Parser')) {
                $parser = new \Smalot\PdfParser\Parser();
                $pdf = $parser->parseFile($filePath);
                $pages = $pdf->getPages();
                
                $content = '';
                foreach ($pages as $page) {
                    $content .= $page->getText() . "\n";
                }
                
                return self::cleanAndProcessContent($content);
            } else {
                // Fallback: return null jika library tidak tersedia
                return null;
            }
        } catch (\Exception $e) {
            return null;
        }
    }

    /**
     * Clean dan process content - split menjadi paragraf
     */
    private static function cleanAndProcessContent($content)
    {
        // Remove extra whitespace
        $content = trim($content);
        
        // Split into paragraphs (double newline atau lebih)
        $paragraphs = preg_split('/\n\s*\n+/', $content);
        
        // Clean each paragraph
        $paragraphs = array_map(function($para) {
            return trim(preg_replace('/\s+/', ' ', $para));
        }, $paragraphs);
        
        // Remove empty paragraphs
        $paragraphs = array_filter($paragraphs, function($para) {
            return !empty($para) && strlen($para) > 10;
        });
        
        // Re-index array
        $paragraphs = array_values($paragraphs);

        if (empty($paragraphs)) {
            return null;
        }

        return $paragraphs;
    }

    /**
     * Group paragraphs into pages (3-4 paragraphs per halaman)
     */
    public static function createPages($paragraphs)
    {
        if (!is_array($paragraphs)) {
            return null;
        }

        $pages = [];
        $currentPage = [];
        $paragraphCount = 0;

        foreach ($paragraphs as $paragraph) {
            $currentPage[] = $paragraph;
            $paragraphCount++;

            // Ganti halaman setelah 3-4 paragraf (random untuk variasi)
            $pageLimit = rand(3, 4);
            if ($paragraphCount >= $pageLimit) {
                $pages[] = implode("\n\n", $currentPage);
                $currentPage = [];
                $paragraphCount = 0;
            }
        }

        // Tambahkan sisa paragraf yang ada
        if (!empty($currentPage)) {
            $pages[] = implode("\n\n", $currentPage);
        }

        return $pages;
    }

    /**
     * Format pages untuk storage - sebagai JSON
     */
    public static function formatPagesForStorage($pages)
    {
        return json_encode($pages, JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT);
    }

    /**
     * Get pages from storage
     */
    public static function getPagesFromStorage($storyContent)
    {
        try {
            return json_decode($storyContent, true) ?? [];
        } catch (\Exception $e) {
            return [];
        }
    }
}
