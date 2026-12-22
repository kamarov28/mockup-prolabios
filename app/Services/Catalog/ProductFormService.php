<?php

namespace App\Services\Catalog;

use App\Traits\HandlesImageUploads;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class ProductFormService
{
    use HandlesImageUploads;

    public const MAX_GALLERY_IMAGES = 10;

    public const MAX_BULK_PRODUCTS = 50;

    /**
     * @param  array<int, mixed>  $existingGallery
     * @return array<int, string>
     */
    public function resolveGalleryImages(Request $request, array $existingGallery = []): array
    {
        $gallery = array_values(array_filter($existingGallery, fn ($v) => is_string($v) && $v !== ''));

        $toRemove = (array) $request->input('remove_gallery', []);
        if ($toRemove !== []) {
            $gallery = array_values(array_diff($gallery, $toRemove));
        }

        $newGalleryImages = $this->handleMultipleImageUploads(
            $request,
            'gallery_files',
            'uploads',
            5242880,
            self::MAX_GALLERY_IMAGES,
            true
        );

        $rawUrls = (string) $request->input('gallery_urls', '');
        $urlItems = [];
        if (trim($rawUrls) !== '') {
            foreach (preg_split('/[\r\n,]+/', $rawUrls) as $line) {
                $u = trim($line);
                if ($u !== '' && preg_match('/^(\/|https?:\/\/)/i', $u)) {
                    $urlItems[] = $u;
                }
            }
        }

        return array_values(
            array_slice(array_merge($gallery, $newGalleryImages, $urlItems), 0, self::MAX_GALLERY_IMAGES)
        );
    }

    /**
     * Normalize request inputs into a consistent product persistence payload.
     *
     * @param  array<int, string>  $galleryImages
     * @return array<string, mixed>
     */
    public function buildPayload(
        Request $request,
        string $title,
        ?string $image,
        ?string $datasheetUrl,
        ?string $msdsUrl,
        array $galleryImages
    ): array {
        $sectorsInput = $request->input('sectors', $request->input('sector'));
        $sectorCsv = is_array($sectorsInput) ? implode(',', array_filter($sectorsInput)) : ($sectorsInput ?: '');

        return [
            'catalog' => $request->input('catalog') ?: '',
            'group_key' => filled($request->input('group_key')) ? Str::limit(trim((string) $request->input('group_key')), 191, '') : null,
            'group_title' => filled($request->input('group_title')) ? Str::limit(trim((string) $request->input('group_title')), 255, '') : null,
            'variant_label' => filled($request->input('variant_label')) ? Str::limit(trim((string) $request->input('variant_label')), 255, '') : null,
            'title' => $title,
            'description' => $request->input('description') ?: '',
            'datasheet_url' => $datasheetUrl,
            'msds_url' => $msdsUrl,
            'category' => $request->input('category'),
            'sub_category' => $request->input('sub_category') ?: null,
            'packaging' => $request->input('packaging') ?: null,
            'function' => $request->input('function') ?: null,
            'reference_method' => $request->input('reference_method') ?: null,
            'sector' => $sectorCsv,
            'principal_id' => $request->input('principal_id') ? (int) $request->input('principal_id') : null,
            'image' => $image,
            'gallery_images' => $galleryImages,
            'price' => (float) $request->input('price', 0),
            'is_featured' => (bool) $request->input('is_featured', false),
        ];
    }

    /**
     * Parse bulk product form rows up to MAX_BULK_PRODUCTS.
     *
     * @param  array<int|string, mixed>  $titles
     * @param  array<string, bool>  $allowedCategoryKeys
     * @return array{rows: array<int, array<string, mixed>>, skipped: int}
     */
    public function parseBulkRows(Request $request, array $titles, array $allowedCategoryKeys): array
    {
        $rows = [];
        $skipped = 0;

        foreach ($titles as $rowKey => $title) {
            if (count($rows) >= self::MAX_BULK_PRODUCTS) {
                break;
            }

            $row = $this->parseBulkRow($request, (string) $rowKey, (string) $title, $allowedCategoryKeys);
            if ($row === null) {
                $skipped++;

                continue;
            }

            $rows[] = $row;
        }

        return [
            'rows' => $rows,
            'skipped' => $skipped,
        ];
    }

    /**
     * @param  array<string, bool>  $allowedCategoryKeys
     * @return array<string, mixed>|null
     */
    private function parseBulkRow(Request $request, string $rowKey, string $title, array $allowedCategoryKeys): ?array
    {
        $cleanTitle = Str::limit(trim($title), 255, '');
        $category = Str::limit(trim((string) $request->input("category.{$rowKey}", '')), 255, '');

        if ($cleanTitle === '' || $category === '') {
            return null;
        }

        if ($allowedCategoryKeys !== [] && ! isset($allowedCategoryKeys[$category])) {
            return null;
        }

        $sectorsInput = $request->input("sectors.{$rowKey}", $request->input("sector.{$rowKey}"));
        $sector = is_array($sectorsInput) ? implode(',', array_filter($sectorsInput)) : ($sectorsInput ?: '');

        $rawPrice = $request->input("price.{$rowKey}", 0);
        $cleanPrice = is_string($rawPrice) ? str_replace(['.', ' ', ','], ['', '', '.'], $rawPrice) : $rawPrice;

        $principalId = $request->input("principal_id.{$rowKey}");

        return [
            'catalog' => Str::limit(trim((string) $request->input("catalog.{$rowKey}", '')), 255, ''),
            'title' => $cleanTitle,
            'category' => $category,
            'sub_category' => Str::limit(trim((string) $request->input("sub_category.{$rowKey}", '')), 255, ''),
            'packaging' => Str::limit(trim((string) $request->input("packaging.{$rowKey}", '')), 255, '') ?: null,
            'function' => (string) $request->input("function.{$rowKey}", '') ?: null,
            'reference_method' => Str::limit(trim((string) $request->input("reference_method.{$rowKey}", '')), 500, '') ?: null,
            'sector' => $sector !== '' ? $sector : null,
            'principal_id' => $principalId ? (int) $principalId : null,
            'datasheet_url' => $this->handlePdfUpload($request, "datasheet_file.{$rowKey}", "datasheet_url.{$rowKey}"),
            'msds_url' => $this->handlePdfUpload($request, "msds_file.{$rowKey}", "msds_url.{$rowKey}", null, 'msds'),
            'description' => (string) $request->input("description.{$rowKey}", ''),
            'image' => $this->handleImageUpload($request, "image_file.{$rowKey}", "image_url.{$rowKey}", '/images/placeholder.svg', 'uploads', 5242880, true),
            'price' => max(0, (float) $cleanPrice),
            'is_featured' => $request->boolean("is_featured.{$rowKey}"),
        ];
    }
}
