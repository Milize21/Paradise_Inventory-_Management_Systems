<?php

namespace App\Console\Commands;

use App\Models\Company;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Str;

class SyncCompanyLogos extends Command
{
    protected $signature = 'companies:sync-logos
                            {--source= : Folder sumber logo (default: Company_Logo di root project)}';

    protected $description = 'Seed/update tabel companies dari file logo di folder Company_Logo (idempotent)';

    private const ALLOWED_EXTENSIONS = ['png', 'jpg', 'jpeg', 'svg', 'webp'];

    public function handle(): int
    {
        $source = $this->option('source') ?: base_path('Company_Logo');

        if (! File::isDirectory($source)) {
            $this->error("Folder sumber tidak ditemukan: {$source}");

            return self::FAILURE;
        }

        $destination = public_path('company-logos');
        File::ensureDirectoryExists($destination);

        $synced = 0;

        foreach (File::files($source) as $file) {
            $extension = strtolower($file->getExtension());

            if (! in_array($extension, self::ALLOWED_EXTENSIONS, true)) {
                $this->warn("Dilewati (bukan gambar): {$file->getFilename()}");

                continue;
            }

            // Nama file -> nama perusahaan: "PT_Qtrans" -> "PT Qtrans"
            $name = Str::squish(str_replace(['_', '-'], ' ', $file->getFilenameWithoutExtension()));
            $slug = Str::slug($name);
            $logoPath = "company-logos/{$slug}.{$extension}";

            File::copy($file->getPathname(), public_path($logoPath));

            Company::updateOrCreate(
                ['slug' => $slug],
                ['name' => $name, 'logo_path' => $logoPath, 'is_active' => true],
            );

            $this->line("Sync: {$name} -> {$logoPath}");
            $synced++;
        }

        $this->info("Selesai. {$synced} perusahaan tersinkron.");

        return self::SUCCESS;
    }
}
