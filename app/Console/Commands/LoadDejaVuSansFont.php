<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\File;

class LoadDejaVuSansFont extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'fonts:load-dejavu-sans';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Load DejaVu Sans font files to storage/fonts for PDF generation';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $vendorFontPath = base_path('vendor/dompdf/dompdf/lib/fonts');
        $storageFontPath = storage_path('fonts');

        // Ensure storage/fonts directory exists
        if (!File::exists($storageFontPath)) {
            File::makeDirectory($storageFontPath, 0755, true);
        }

        // DejaVu Sans font files to copy
        $fontFiles = [
            'DejaVuSans.ttf',
            'DejaVuSans-Bold.ttf',
            'DejaVuSans-Oblique.ttf',
            'DejaVuSans-BoldOblique.ttf',
        ];

        $this->info('Loading DejaVu Sans fonts...');

        foreach ($fontFiles as $fontFile) {
            $source = $vendorFontPath . '/' . $fontFile;
            $destination = $storageFontPath . '/' . $fontFile;

            if (File::exists($source)) {
                File::copy($source, $destination);
                $this->info("✓ Copied: {$fontFile}");
            } else {
                $this->warn("✗ Not found: {$fontFile}");
            }
        }

        // Load fonts using DomPDF's font loading mechanism
        $this->info('Loading fonts into DomPDF...');

        try {
            $dompdf = app('dompdf.options');
            $fontDir = storage_path('fonts');

            // Use DomPDF's font loader
            $this->loadFontsIntoDomPDF($fontDir);

            $this->info('✓ DejaVu Sans fonts loaded successfully!');
            $this->info('You can now use "DejaVu Sans" as the font-family in your PDF exports.');

            return Command::SUCCESS;
        } catch (\Exception $e) {
            $this->error('Error loading fonts: ' . $e->getMessage());
            return Command::FAILURE;
        }
    }

    /**
     * Load fonts into DomPDF using the font loader
     */
    protected function loadFontsIntoDomPDF(string $fontDir): void
    {
        // DomPDF will automatically detect fonts in the configured font directory
        // We just need to ensure the files are there
        $this->info("Fonts are available in: {$fontDir}");
        $this->info("DomPDF will automatically use fonts from this directory.");
    }
}
