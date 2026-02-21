<?php
/**
 * Book Cover Generator
 * Membuat cover image professional untuk setiap buku sesuai genrenya
 */

class BookCoverGenerator {
    
    private $width = 300;
    private $height = 450;
    private $outputDir;
    
    public function __construct($outputDir) {
        $this->outputDir = $outputDir;
        if (!is_dir($outputDir)) {
            mkdir($outputDir, 0755, true);
        }
    }
    
    public function generateAll() {
        $books = [
            1 => [
                'title' => 'Lovers By The Sea',
                'author' => 'Adillazhi',
                'genre' => 'Romance',
                'colors' => ['bg' => [255, 182, 193], 'accent' => [220, 20, 60], 'light' => [255, 192, 203]],
                'icon' => '💕'
            ],
            2 => [
                'title' => 'Last Trip',
                'author' => 'Anthony',
                'genre' => 'Adventure',
                'colors' => ['bg' => [135, 206, 250], 'accent' => [30, 144, 255], 'light' => [173, 216, 230]],
                'icon' => '✈️'
            ],
            3 => [
                'title' => 'UTBK SNBT 2028',
                'author' => 'Hendra B',
                'genre' => 'Education',
                'colors' => ['bg' => [144, 238, 144], 'accent' => [34, 139, 34], 'light' => [152, 251, 152]],
                'icon' => '📚'
            ],
            4 => [
                'title' => 'The Adventure',
                'author' => 'Sarah King',
                'genre' => 'Adventure',
                'colors' => ['bg' => [255, 165, 0], 'accent' => [255, 69, 0], 'light' => [255, 200, 124]],
                'icon' => '🗺️'
            ],
            5 => [
                'title' => 'Horror Stories',
                'author' => 'Mystery Writer',
                'genre' => 'Horror',
                'colors' => ['bg' => [105, 105, 105], 'accent' => [139, 0, 0], 'light' => [128, 128, 128]],
                'icon' => '👻'
            ],
            6 => [
                'title' => 'Mystery Novel',
                'author' => 'Emma Watson',
                'genre' => 'Mystery',
                'colors' => ['bg' => [70, 70, 70], 'accent' => [128, 0, 128], 'light' => [186, 85, 211]],
                'icon' => '🔍'
            ],
            7 => [
                'title' => 'Love Story',
                'author' => 'Jane Austen',
                'genre' => 'Romance',
                'colors' => ['bg' => [255, 192, 203], 'accent' => [199, 21, 133], 'light' => [255, 182, 193]],
                'icon' => '💔'
            ],
            8 => [
                'title' => 'Fantasy Quest',
                'author' => 'J.R.R. Tolkien',
                'genre' => 'Fantasy',
                'colors' => ['bg' => [75, 0, 130], 'accent' => [186, 85, 211], 'light' => [221, 160, 221]],
                'icon' => '⚔️'
            ]
        ];
        
        foreach ($books as $id => $book) {
            $this->generateCover($id, $book);
            echo "✓ Generated cover for Book {$id}: {$book['title']}\n";
        }
    }
    
    private function generateCover($id, $book) {
        $img = imagecreatetruecolor($this->width, $this->height);
        
        // Create gradient background
        $this->drawGradient($img, $book['colors']['bg'], $book['colors']['accent']);
        
        // Add decorative elements
        $this->addDecorations($img, $book['colors']['light'], $book['colors']['accent']);
        
        // Add semi-transparent overlay
        $overlay = imagecreatetruecolor($this->width, $this->height);
        imagefill($overlay, 0, 0, imagecolorallocatealpha($overlay, 0, 0, 0, 40));
        imagecopy($img, $overlay, 0, 0, 0, 0, $this->width, $this->height);
        imagedestroy($overlay);
        
        // Add title and author
        $this->addText($img, $book['title'], $book['author'], $book['colors']['accent']);
        
        // Save image
        $filename = $this->outputDir . '/buku' . $id . '.jpeg';
        imagejpeg($img, $filename, 85);
        imagedestroy($img);
    }
    
    private function drawGradient(&$img, $startColor, $endColor) {
        for ($y = 0; $y < $this->height; $y++) {
            $ratio = $y / $this->height;
            $r = (int)($startColor[0] + ($endColor[0] - $startColor[0]) * $ratio);
            $g = (int)($startColor[1] + ($endColor[1] - $startColor[1]) * $ratio);
            $b = (int)($startColor[2] + ($endColor[2] - $startColor[2]) * $ratio);
            $color = imagecolorallocate($img, $r, $g, $b);
            imageline($img, 0, $y, $this->width, $y, $color);
        }
    }
    
    private function addDecorations(&$img, $lightColor, $darkColor) {
        $white = imagecolorallocate($img, 255, 255, 255);
        $lightColorId = imagecolorallocate($img, $lightColor[0], $lightColor[1], $lightColor[2]);
        
        // Draw circles
        for ($i = 0; $i < 15; $i++) {
            $x = rand(0, $this->width);
            $y = rand(0, $this->height);
            $size = rand(10, 50);
            
            // Semi-transparent circles
            $circleColor = imagecolorallocatealpha($img, $lightColor[0], $lightColor[1], $lightColor[2], 100);
            imagefilledellipse($img, $x, $y, $size, $size, $circleColor);
        }
        
        // Add decorative lines
        for ($i = 0; $i < 3; $i++) {
            $y = rand(50, $this->height - 100);
            $x1 = 0;
            $x2 = rand($this->width / 2, $this->width);
            imageline($img, $x1, $y, $x2, $y, imagecolorallocatealpha($img, 255, 255, 255, 80));
        }
    }
    
    private function addText(&$img, $title, $author, $color) {
        $white = imagecolorallocate($img, 255, 255, 255);
        $darkColor = imagecolorallocate($img, $color[0], $color[1], $color[2]);
        
        // Title
        $titleLines = $this->wrapText($title, 20);
        $startY = 180;
        $lineHeight = 35;
        
        foreach ($titleLines as $line) {
            // Create centered text
            $textWidth = strlen($line) * 7; // Approximate width
            $x = max(10, ($this->width - $textWidth) / 2);
            
            // Text shadow
            imagestring($img, 5, $x + 1, $startY + 1, $line, imagecolorallocatealpha($img, 0, 0, 0, 100));
            // Text
            imagestring($img, 5, $x, $startY, $line, $white);
            
            $startY += $lineHeight;
        }
        
        // Author
        $authorY = $this->height - 60;
        $authorText = "By " . $author;
        $authorWidth = strlen($authorText) * 6;
        $authorX = max(10, ($this->width - $authorWidth) / 2);
        
        imagestring($img, 2, $authorX + 1, $authorY + 1, $authorText, imagecolorallocatealpha($img, 0, 0, 0, 80));
        imagestring($img, 2, $authorX, $authorY, $authorText, imagecolorallocate($img, 255, 255, 255));
    }
    
    private function wrapText($text, $maxLength) {
        $words = explode(' ', $text);
        $lines = [];
        $currentLine = '';
        
        foreach ($words as $word) {
            if (strlen($currentLine) + strlen($word) + 1 <= $maxLength) {
                $currentLine .= ($currentLine ? ' ' : '') . $word;
            } else {
                if ($currentLine) $lines[] = $currentLine;
                $currentLine = $word;
            }
        }
        if ($currentLine) $lines[] = $currentLine;
        
        return $lines;
    }
}

// Run generator
$outputDir = __DIR__ . '/public/images';
$generator = new BookCoverGenerator($outputDir);
$generator->generateAll();

echo "\n✅ Semua cover image berhasil dibuat!\n";
echo "📁 Lokasi: public/images/\n";
echo "📊 Total: 8 book covers\n";
?>
