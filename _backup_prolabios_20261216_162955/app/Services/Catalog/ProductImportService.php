<?php

namespace App\Services\Catalog;

use App\Helpers\HtmlSanitizer;
use App\Models\Principal;
use App\Models\Product;
use App\Models\ProductCategory;
use App\Models\Sector;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Str;
use PhpOffice\PhpSpreadsheet\IOFactory;
use PhpOffice\PhpSpreadsheet\Spreadsheet;

class ProductImportService
{
    protected ProductService $productService;

    public function __construct(ProductService $productService)
    {
        $this->productService = $productService;
    }

    /**
    /**
     * Generate standard Excel (.xlsx) template for bulk product import.
     */
    public function generateTemplate(): Spreadsheet
    {
        return (new ProductTemplateGenerator)->generate();
    }

    /**
     * Parse and import products from uploaded Excel or CSV file.
     *
     * @return array{success: bool, imported: int, skipped: int, errors: array<string>}
     */
    public function import(UploadedFile $file): array
    {
        $spreadsheet = IOFactory::load($file->getRealPath());
        $sheet = $spreadsheet->getActiveSheet();
        $rows = $sheet->toArray(null, true, true, true);

        if (count($rows) <= 1) {
            return [
                'success' => false,
                'imported' => 0,
                'skipped' => 0,
                'errors' => ['File spreadsheet kosong atau hanya berisi baris header.'],
            ];
        }

        // Build lookup tables
        $categoryLookup = [];
        foreach (ProductCategory::all() as $cat) {
            $categoryLookup[strtolower(trim($cat->key))] = $cat->key;
            $categoryLookup[strtolower(trim($cat->name))] = $cat->key;
        }

        $principalIdLookup = [];
        $principalNameLookup = [];
        $principalSlugLookup = [];
        foreach (Principal::all() as $pr) {
            $principalIdLookup[(string) $pr->id] = $pr->id;
            $principalNameLookup[strtolower(trim($pr->name))] = $pr->id;
            $slug = Str::slug($pr->name);
            if ($slug !== '') {
                $principalSlugLookup[$slug] = $pr->id;
            }
        }

        $sectorLookup = [];
        foreach (Sector::all() as $sec) {
            $sectorLookup[(string) $sec->id] = $sec->id;
            $sectorLookup[strtolower(trim($sec->name))] = $sec->id;
        }

        // Cache daftar judul dan katalog yang sudah ada untuk skip duplikat secara otomatis
        $existingTitles = array_fill_keys(
            Product::query()->pluck('title')->map(fn ($t) => strtolower(trim((string) $t)))->filter()->all(),
            true
        );
        $existingCatalogs = array_fill_keys(
            Product::query()->whereNotNull('catalog')->where('catalog', '!=', '')->pluck('catalog')->map(fn ($c) => strtolower(trim((string) $c)))->filter()->all(),
            true
        );
        $seenTitlesInBatch = [];
        $seenCatalogsInBatch = [];

        // Build dynamic header column mapping from row 1 to support custom/exported sheets
        $headerRow = reset($rows);
        $colMap = [];
        if (is_array($headerRow)) {
            foreach ($headerRow as $colLetter => $headerText) {
                $norm = strtolower(trim((string) $headerText));
                if (in_array($norm, ['nomor katalog', 'katalog', 'catalog', 'catalogue', 'sku'], true)) {
                    $colMap['catalog'] = $colLetter;
                } elseif (in_array($norm, ['nama produk', 'nama produk *', 'title', 'nama', 'product name'], true)) {
                    $colMap['title'] = $colLetter;
                } elseif (str_starts_with($norm, 'kategori') || $norm === 'category') {
                    $colMap['category'] = $colLetter;
                } elseif (str_starts_with($norm, 'subkategori') || str_starts_with($norm, 'sub-kategori') || str_starts_with($norm, 'sub category') || str_starts_with($norm, 'sub-category') || $norm === 'subcategory' || $norm === 'sub-category') {
                    $colMap['sub_category'] = $colLetter;
                } elseif (in_array($norm, ['kemasan', 'packaging', 'satuan', 'package', 'pack'], true)) {
                    $colMap['packaging'] = $colLetter;
                } elseif (in_array($norm, ['fungsi', 'function', 'aplikasi', 'application'], true)) {
                    $colMap['function'] = $colLetter;
                } elseif (in_array($norm, ['metode referensi', 'method reference', 'metode', 'reference method', 'standard'], true)) {
                    $colMap['reference_method'] = $colLetter;
                } elseif (in_array($norm, ['harga', 'harga (rp)', 'price', 'price list', 'harga produk'], true)) {
                    $colMap['price'] = $colLetter;
                } elseif (in_array($norm, ['stok', 'stock', 'qty'], true)) {
                    $colMap['stock'] = $colLetter;
                } elseif (
                    in_array($norm, ['prinsipal', 'principal', 'brand', 'manufaktur', 'manufacturer', 'merk', 'merek', 'pabrikan', 'nama prinsipal', 'nama principal', 'vendor'], true)
                    || str_contains($norm, 'principal')
                    || str_contains($norm, 'prinsipal')
                    || str_contains($norm, 'brand')
                    || str_contains($norm, 'manufaktur')
                    || str_contains($norm, 'manufacturer')
                    || str_contains($norm, 'pabrikan')
                ) {
                    $colMap['principal'] = $colLetter;
                } elseif (in_array($norm, ['sektor industri', 'sektor', 'sector'], true)) {
                    $colMap['sector'] = $colLetter;
                } elseif (in_array($norm, ['url cover gambar', 'cover', 'image', 'gambar', 'foto'], true)) {
                    $colMap['image'] = $colLetter;
                } elseif (in_array($norm, ['url datasheet pdf', 'datasheet', 'pdf', 'dokumen', 'spesifikasi pdf'], true)) {
                    $colMap['datasheet'] = $colLetter;
                } elseif (in_array($norm, ['url msds pdf', 'url msds', 'msds', 'sds', 'safety data sheet', 'lembar data keselamatan'], true) || str_contains($norm, 'msds') || str_contains($norm, 'sds')) {
                    $colMap['msds'] = $colLetter;
                } elseif (in_array($norm, ['deskripsi produk', 'deskripsi', 'rincian'], true)) {
                    $colMap['description'] = $colLetter;
                } elseif ($norm === 'description' && ! isset($colMap['title'])) {
                    $colMap['title'] = $colLetter;
                }
            }
        }

        $hasMappedHeaders = ! empty($colMap);

        $productsToStore = [];
        $skipped = 0;
        $errors = [];
        $rowIndex = 1;

        foreach ($rows as $row) {
            if ($rowIndex === 1) {
                $rowIndex++;

                continue; // Skip header
            }
            $rowIndex++;

            $catalog = trim((string) ($row[$colMap['catalog'] ?? 'A'] ?? ''));
            $rawTitle = trim((string) ($row[$colMap['title'] ?? 'B'] ?? ''));
            $rawCategory = trim((string) ($row[$colMap['category'] ?? 'C'] ?? ''));

            // Abaikan baris kosong total
            if ($rawTitle === '' && $catalog === '' && $rawCategory === '') {
                continue;
            }

            if ($rawTitle === '') {
                $skipped++;
                $errors[] = "Baris {$rowIndex}: Nama produk kosong.";

                continue;
            }

            // Ekstrak baris pertama sebagai Judul Produk resmi jika di sel Excel ada deskripsi/daftar komposisi multiline
            $titleLines = array_values(array_filter(array_map('trim', preg_split('/\r\n|\r|\n/', $rawTitle)), fn ($l) => $l !== ''));
            $extractedTitle = $titleLines[0] ?? $rawTitle;
            // Bersihkan koma atau titik dua yang menggantung di akhir baris judul (misal: "Listeria System 18 R - REAGENT,")
            $extractedTitle = rtrim($extractedTitle, " ,:\t\n\r\0\x0B");

            $titleAppendedDesc = '';
            if (count($titleLines) > 1) {
                // Sisa baris dari sel nama produk otomatis dipindahkan menjadi deskripsi terstruktur (HTML list)
                $descLines = array_values(array_filter(array_slice($titleLines, 1), fn ($l) => ! str_starts_with(strtolower($l), 'consist of')));
                $titleAppendedDesc = '<div class="product-composition-list"><p><strong>Komposisi / Rincian:</strong></p><ul>';
                foreach ($descLines as $dLine) {
                    $cleanDLine = preg_replace('/^\d+[\.\)]\s*/', '', $dLine); // buang nomor urut jika ada
                    $titleAppendedDesc .= '<li>'.e($cleanDLine).'</li>';
                }
                $titleAppendedDesc .= '</ul></div>';
            }

            $title = $extractedTitle !== '' ? $extractedTitle : $rawTitle;

            if ($rawCategory === '') {
                $skipped++;
                $errors[] = "Baris {$rowIndex} ('{$title}'): Dilewati karena kolom Kategori wajib diisi.";

                continue;
            }

            $normTitle = strtolower($title);
            $normCatalog = strtolower($catalog);

            // Cek duplikat judul terhadap database & file yang sedang diproses
            if (isset($existingTitles[$normTitle]) || isset($seenTitlesInBatch[$normTitle])) {
                $skipped++;
                $errors[] = "Baris {$rowIndex} ('{$title}'): Dilewati karena judul produk sudah ada di database/file (duplikat).";

                continue;
            }

            // Cek duplikat nomor katalog jika diisi
            if ($catalog !== '' && (isset($existingCatalogs[$normCatalog]) || isset($seenCatalogsInBatch[$normCatalog]))) {
                $skipped++;
                $errors[] = "Baris {$rowIndex} ('{$title}'): Dilewati karena nomor katalog '{$catalog}' sudah ada di database/file (duplikat).";

                continue;
            }

            $seenTitlesInBatch[$normTitle] = true;
            if ($catalog !== '') {
                $seenCatalogsInBatch[$normCatalog] = true;
            }

            $catKey = $categoryLookup[strtolower($rawCategory)] ?? null;
            $parentCat = null;

            if (! $catKey) {
                // Auto-create kategori baru jika belum terdaftar di database
                $catSlug = Str::slug($rawCategory);
                if ($catSlug === '') {
                    $catSlug = 'kategori-'.time();
                }

                $parentCat = ProductCategory::whereNull('parent_id')
                    ->where(function ($q) use ($rawCategory, $catSlug) {
                        $q->where('key', $catSlug)
                            ->orWhereRaw('LOWER(name) = ?', [strtolower($rawCategory)]);
                    })->first();

                if (! $parentCat) {
                    $uniqueKey = $catSlug;
                    $counter = 1;
                    while (ProductCategory::where('key', $uniqueKey)->exists()) {
                        $uniqueKey = $catSlug.'-'.$counter++;
                    }

                    $parentCat = ProductCategory::create([
                        'key' => $uniqueKey,
                        'name' => $rawCategory,
                        'parent_id' => null,
                        'sort_order' => (ProductCategory::whereNull('parent_id')->max('sort_order') ?? 0) + 1,
                    ]);
                }

                $catKey = $parentCat->key;
                $categoryLookup[strtolower($rawCategory)] = $catKey;
                $categoryLookup[strtolower($parentCat->name)] = $catKey;
                $categoryLookup[strtolower($parentCat->key)] = $catKey;
            } else {
                $parentCat = ProductCategory::whereNull('parent_id')->where('key', $catKey)->first();
            }

            // Auto-create sub-kategori jika belum ada di bawah kategori induk
            $subCategory = trim((string) ($row[$colMap['sub_category'] ?? 'D'] ?? ''));
            $subCategoryKey = null;

            if ($subCategory !== '') {
                $subSlug = Str::slug($subCategory);
                if ($subSlug === '') {
                    $subSlug = 'sub-'.time();
                }

                $childCat = null;
                if ($parentCat) {
                    $childCat = ProductCategory::where('parent_id', $parentCat->id)
                        ->where(function ($q) use ($subCategory, $subSlug) {
                            $q->where('key', $subSlug)
                                ->orWhereRaw('LOWER(name) = ?', [strtolower($subCategory)]);
                        })->first();

                    if (! $childCat) {
                        $uniqueSubKey = $subSlug;
                        $counter = 1;
                        while (ProductCategory::where('key', $uniqueSubKey)->exists()) {
                            $uniqueSubKey = $subSlug.'-'.$counter++;
                        }

                        $childCat = ProductCategory::create([
                            'key' => $uniqueSubKey,
                            'name' => $subCategory,
                            'parent_id' => $parentCat->id,
                            'sort_order' => (ProductCategory::where('parent_id', $parentCat->id)->max('sort_order') ?? 0) + 1,
                        ]);
                    }
                }

                $subCategoryKey = $childCat ? $childCat->key : $subSlug;
            }

            // Parse harga (dukung float/numeric asli Excel maupun string berformat Rp / titik ribuan)
            $rawPriceVal = isset($colMap['price']) ? ($row[$colMap['price']] ?? 0) : (! $hasMappedHeaders ? ($row['E'] ?? 0) : 0);
            if (is_int($rawPriceVal) || is_float($rawPriceVal)) {
                $price = max(0.0, (float) $rawPriceVal);
            } else {
                $rawPrice = trim((string) $rawPriceVal);
                // Hapus desimal .00 atau ,00 di ujung jika ada sebelum membersihkan pemisah ribuan
                $rawPrice = preg_replace('/[.,]00$/', '', $rawPrice);
                $cleanPrice = preg_replace('/[^\d]/', '', $rawPrice);
                $price = $cleanPrice !== '' ? (float) $cleanPrice : 0.0;
            }

            // Parse stok
            $rawStock = isset($colMap['stock']) ? (string) ($row[$colMap['stock']] ?? '0') : (! $hasMappedHeaders ? (string) ($row['F'] ?? '0') : '0');
            $cleanStock = preg_replace('/[^\d]/', '', $rawStock);
            $stock = $cleanStock !== '' ? (int) $cleanStock : 0;

            // Parse prinsipal
            $rawPrincipal = isset($colMap['principal']) ? trim((string) ($row[$colMap['principal']] ?? '')) : (! $hasMappedHeaders ? trim((string) ($row['G'] ?? '')) : '');
            $principalId = null;
            if ($rawPrincipal !== '') {
                $normPrincipal = strtolower($rawPrincipal);
                $slugPrincipal = Str::slug($rawPrincipal);

                // 1. Direct ID match jika cell berupa numeric ID prinsipal
                if (ctype_digit($rawPrincipal) && isset($principalIdLookup[$rawPrincipal])) {
                    $principalId = $principalIdLookup[$rawPrincipal];
                }
                // 2. Direct exact name match (case-insensitive di memory)
                elseif (isset($principalNameLookup[$normPrincipal])) {
                    $principalId = $principalNameLookup[$normPrincipal];
                }
                // 3. Slug match (menghindari conflict perbedaan aksen / simbol seperti bioMerieux vs biomerieux)
                elseif ($slugPrincipal !== '' && isset($principalSlugLookup[$slugPrincipal])) {
                    $principalId = $principalSlugLookup[$slugPrincipal];
                }
                // 4. Cek langsung ke database (mencegah duplikasi jika prinsipal baru ditambahkan di tab lain)
                elseif ($existingPr = Principal::whereRaw('LOWER(TRIM(name)) = ?', [$normPrincipal])->first()) {
                    $principalId = $existingPr->id;
                    $principalIdLookup[(string) $existingPr->id] = $existingPr->id;
                    $principalNameLookup[$normPrincipal] = $existingPr->id;
                    $principalNameLookup[strtolower(trim($existingPr->name))] = $existingPr->id;
                    if ($slugPrincipal !== '') {
                        $principalSlugLookup[$slugPrincipal] = $existingPr->id;
                    }
                }
                // 5. Fuzzy prefix match terhadap prinsipal yang sudah ada (min 3 huruf agar tidak salah cocok)
                else {
                    if (strlen($normPrincipal) >= 3) {
                        foreach ($principalNameLookup as $existingName => $pId) {
                            if (strlen($existingName) >= 3 && (str_starts_with($normPrincipal, $existingName) || str_starts_with($existingName, $normPrincipal))) {
                                $principalId = $pId;
                                break;
                            }
                        }
                    }

                    // 6. Jika benar-benar belum ada, otomatis buat prinsipal baru tanpa duplikasi/conflict
                    if (! $principalId) {
                        $newPr = Principal::firstOrCreate(
                            ['name' => $rawPrincipal],
                            ['status' => 'online']
                        );
                        $principalId = $newPr->id;
                        $principalIdLookup[(string) $newPr->id] = $newPr->id;
                        $principalNameLookup[$normPrincipal] = $newPr->id;
                        $principalNameLookup[strtolower(trim($newPr->name))] = $newPr->id;
                        if ($slugPrincipal !== '') {
                            $principalSlugLookup[$slugPrincipal] = $newPr->id;
                        }

                        Cache::forget(ProductService::PRINCIPALS_MAP_CACHE);
                    }
                }
            }

            // Parse sektor industri
            $rawSector = isset($colMap['sector']) ? trim((string) ($row[$colMap['sector']] ?? '')) : (! $hasMappedHeaders ? trim((string) ($row['H'] ?? '')) : '');
            $matchedSectorIds = [];
            if ($rawSector !== '') {
                $sectorParts = array_map('trim', explode(',', $rawSector));
                foreach ($sectorParts as $part) {
                    if ($part === '') {
                        continue;
                    }
                    $normPart = strtolower($part);
                    if (isset($sectorLookup[$normPart])) {
                        $matchedSectorIds[] = $sectorLookup[$normPart];
                    } else {
                        $foundId = null;
                        foreach ($sectorLookup as $lookupKey => $sectorId) {
                            if (strlen($lookupKey) >= 5 && (str_starts_with($normPart, $lookupKey) || str_starts_with($lookupKey, $normPart))) {
                                $foundId = $sectorId;
                                break;
                            }
                        }

                        if ($foundId) {
                            $matchedSectorIds[] = $foundId;
                        } else {
                            // Auto-create new sector if it does not exist in database yet
                            $baseId = Str::slug($part);
                            if ($baseId === '') {
                                $baseId = 'sektor-'.time();
                            }
                            $sectorId = $baseId;
                            $counter = 1;
                            while (Sector::where('id', $sectorId)->exists()) {
                                $sectorId = $baseId.'-'.$counter++;
                            }

                            Sector::create([
                                'id' => $sectorId,
                                'name' => $part,
                                'description' => null,
                                'image' => null,
                            ]);

                            app(SectorService::class)->clearCache();

                            $matchedSectorIds[] = $sectorId;
                            $sectorLookup[$normPart] = $sectorId;
                            $sectorLookup[strtolower($sectorId)] = $sectorId;
                            $sectorLookup[strtolower($part)] = $sectorId;
                        }
                    }
                }
            }
            $sectorCsv = ! empty($matchedSectorIds) ? implode(',', array_unique($matchedSectorIds)) : null;

            // Spesifikasi Baru: Kemasan, Fungsi, Metode Referensi
            $packaging = isset($colMap['packaging']) ? trim((string) ($row[$colMap['packaging']] ?? '')) : (! $hasMappedHeaders && isset($row['I']) && ! preg_match('/^(\/|https?:\/\/|storage)/i', trim((string) $row['I'])) ? trim((string) $row['I']) : '');
            $function = isset($colMap['function']) ? trim((string) ($row[$colMap['function']] ?? '')) : (! $hasMappedHeaders && isset($row['J']) && ! preg_match('/^(\/|https?:\/\/|storage)/i', trim((string) $row['J'])) ? trim((string) $row['J']) : '');
            $refMethod = isset($colMap['reference_method']) ? trim((string) ($row[$colMap['reference_method']] ?? '')) : (! $hasMappedHeaders && isset($row['K']) && ! str_contains(trim((string) $row['K']), '<') && strlen(trim((string) $row['K'])) < 100 ? trim((string) $row['K']) : '');

            // URL Cover, PDF Datasheet, & PDF MSDS
            $imageUrl = isset($colMap['image']) ? trim((string) ($row[$colMap['image']] ?? '')) : (! $hasMappedHeaders ? (isset($row['L']) ? trim((string) $row['L']) : (isset($row['I']) && preg_match('/^(\/|https?:\/\/|storage)/i', trim((string) $row['I'])) ? trim((string) $row['I']) : '')) : '');
            $datasheetUrl = isset($colMap['datasheet']) ? trim((string) ($row[$colMap['datasheet']] ?? '')) : (! $hasMappedHeaders ? (isset($row['M']) ? trim((string) $row['M']) : (isset($row['J']) && preg_match('/^(\/|https?:\/\/|storage)/i', trim((string) $row['J'])) ? trim((string) $row['J']) : '')) : '');
            $msdsUrl = isset($colMap['msds']) ? trim((string) ($row[$colMap['msds']] ?? '')) : (! $hasMappedHeaders && isset($row['N']) && preg_match('/^(\/|https?:\/\/|storage)/i', trim((string) $row['N'])) ? trim((string) $row['N']) : '');
            $rawDescription = isset($colMap['description']) ? trim((string) ($row[$colMap['description']] ?? '')) : (! $hasMappedHeaders ? (isset($row['O']) ? trim((string) $row['O']) : (isset($row['N']) ? trim((string) $row['N']) : (isset($row['K']) ? trim((string) $row['K']) : ''))) : '');

            $description = $rawDescription;
            if ($titleAppendedDesc !== '') {
                $description = $description !== '' ? $description.'<br><br>'.$titleAppendedDesc : $titleAppendedDesc;
            }

            if (str_starts_with($imageUrl, 'storage/')) {
                $imageUrl = '/'.$imageUrl;
            }
            if (str_starts_with($datasheetUrl, 'storage/')) {
                $datasheetUrl = '/'.$datasheetUrl;
            }
            if (str_starts_with($msdsUrl, 'storage/')) {
                $msdsUrl = '/'.$msdsUrl;
            }

            $isUrlOrPath = fn (string $val) => $val !== '' && (preg_match('/^(\/|https?:\/\/)/i', $val) === 1);

            $productsToStore[] = [
                'catalog' => Str::limit($catalog, 255, ''),
                'title' => Str::limit($title, 255, ''),
                'category' => $catKey,
                'sub_category' => $subCategoryKey ?: (Str::limit($subCategory, 255, '') ?: null),
                'packaging' => Str::limit($packaging, 255, '') ?: null,
                'function' => ! empty($function) ? HtmlSanitizer::clean($function) : null,
                'reference_method' => Str::limit($refMethod, 500, '') ?: null,
                'sector' => $sectorCsv,
                'principal_id' => $principalId,
                'datasheet_url' => $isUrlOrPath($datasheetUrl) ? $datasheetUrl : null,
                'msds_url' => $isUrlOrPath($msdsUrl) ? $msdsUrl : null,
                'description' => HtmlSanitizer::clean($description),
                'image' => $isUrlOrPath($imageUrl) ? $imageUrl : '/images/placeholder.svg',
                'price' => $price,
                'stock' => $stock,
            ];
        }

        $savedCount = count($productsToStore);
        if ($savedCount > 0) {
            $this->productService->upsertProducts($productsToStore);
        }

        return [
            'success' => $savedCount > 0,
            'imported' => $savedCount,
            'skipped' => $skipped,
            'errors' => $errors,
        ];
    }
}
