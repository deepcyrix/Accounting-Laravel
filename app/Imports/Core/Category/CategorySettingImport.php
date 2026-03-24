<?php

namespace App\Imports\Core\Category;

use App\Concerns\ExcelSkipsFailures;
use App\Exports\ImportFailureExport;
use App\Models\Core\Category;
use App\Models\Organization;
use App\Models\User;
use App\Notifications\ImportNotification;
use Illuminate\Support\Facades\Storage;
use Maatwebsite\Excel\Concerns\Importable;
use Maatwebsite\Excel\Concerns\OnEachRow;
use Maatwebsite\Excel\Concerns\SkipsEmptyRows;
use Maatwebsite\Excel\Concerns\SkipsOnFailure;
use Maatwebsite\Excel\Concerns\WithChunkReading;
use Maatwebsite\Excel\Concerns\WithEvents;
use Maatwebsite\Excel\Concerns\WithHeadingRow;
use Maatwebsite\Excel\Concerns\WithMultipleSheets;
use Maatwebsite\Excel\Concerns\WithUpserts;
use Maatwebsite\Excel\Concerns\WithValidation;
use Maatwebsite\Excel\Events\AfterImport;
use Maatwebsite\Excel\Events\ImportFailed;
use Maatwebsite\Excel\Row;

class CategorySettingImport implements OnEachRow, SkipsEmptyRows, SkipsOnFailure, WithChunkReading, WithEvents, WithHeadingRow, WithMultipleSheets, WithUpserts, WithValidation
{

    use ExcelSkipsFailures;
    use Importable;

    public $organization;

    public $creator_id;

    public $importedBy;

    public $success_rows = 0;

    public $skipped_rows = 0;

    protected $categoryPathCache;

    public function __construct(Organization $organization, $creator_id)
    {
        $this->organization = $organization;
        $this->creator_id = $creator_id;
        $this->importedBy = User::find($creator_id);
    }

    /**
     * @return array
     *               First Sheet only will be imported
     */
    public function sheets(): array
    {
        return [
            0 => $this,
        ];
    }

    public function registerEvents(): array
    {
        return [
            ImportFailed::class => function (ImportFailed $event) {
                // $this->importedBy->notify(new FailedImportNotification('Customer', $this->creator_id));
            },
            AfterImport::class => function (AfterImport $event) {
                $parsedFailure = $this->getParsedFailures();
                $failedRowsCount = $parsedFailure->count();
                $array_action = null;

                if ($this?->failures()?->isNotEmpty() ?? false) {
                    $fileType = 'xlsx';
                    $fileName = "{$this->organization->code}-customer-import";
                    $timestamp = now()->format('Y-m-d-H-i-s');
                    $fileError = "{$fileName}-{$timestamp}-errors.{$fileType}";

                    try {
                        (new ImportFailureExport($parsedFailure))
                            ->store("imports/temp/{$fileError}", 'local_public');

                        $array_action = [[
                            'type' => 'url',
                            'display' => 'Download for more information about failed rows.',
                            'link' => Storage::url("imports/temp/{$fileError}"),
                        ]];

                        $this->importedBy->notify(new ImportNotification(
                            $this->creator_id,
                            $this->success_rows,
                            $this->skipped_rows,
                            $failedRowsCount, // Failed Rows count
                            $parsedFailure,
                            $array_action
                        ));

                    } catch (\Exception $e) {
                        // Do nothing if file does not exist
                    }
                }
            },
        ];
    }

    public function onRow(Row $row)
    {
        $row = $row->toArray();

        $entry = new Category();
        $entry->organization_id = $this->organization->id;
        $entry->name = $row['Category Name'];
        $entry->description = $row['Description'];
        $entry->color = $row['Color'];

        $path = $row['Path Level Guide'] ?? null;

        $parentId = null;

        if ($path) {

            $segments = collect(explode('>', $path))
                ->map(fn($item) => trim($item))
                ->filter()
                ->values();

            $currentPath = '';

            foreach ($segments as $segment) {

                // Build unique path key
                $currentPath = $currentPath
                    ? $currentPath . ' > ' . $segment
                    : $segment;

                // Check cache first
                if (isset($this->categoryPathCache[$currentPath])) {
                    $parentId = $this->categoryPathCache[$currentPath]->id;
                    continue;
                }

                // Try DB
                $category = Category::where('organization_id', $this->organization->id)
                    ->where('name', $segment)
                    ->where('parent_id', $parentId)
                    ->first();

                // Create if not exists
                if (!$category) {
                    $category = new Category();

                    $category->code = generateModelCode(
                        $category,
                        'CT',
                        false,
                        null,
                        null,
                        $this->organization->id
                    );

                    $category->organization_id = $this->organization->id;
                    $category->name = $segment;
                    $category->parent_id = $parentId;

                    $category->saveQuietly();

                    // Optional: defer this later for performance
                    // Category::scoped([...])->fixTree();
                }

                // Cache it
                $this->categoryPathCache[$currentPath] = $category;

                // Move down the tree
                $parentId = $category->id;
            }

            // Final node is the actual entry
            $entry->parent_id = $parentId;
        }

        // if ($row['Parent']) {
        //     $parent_category = Category::where('user_code', $row['Parent'])->first();
        //     $entry->parent_id = $parent_category->id;
        // }

        $entry->save();

        $this->success_rows++;
    }

    public function rules(): array
    {
        $organization = $this->organization;
        return [
            'Category Name' => ['required', 'string', 'max:30'],
            // 'Code' => [
            //     'required',
            //     'alpha_num',
            //     'max:20',
            //     // Unique within the organization
            //     \Illuminate\Validation\Rule::unique('categories', 'user_code')
            //         ->where(function ($query) use($organization) {
            //             $query->where('organization_id', $organization->id);
            //         }),
            // ],
            'Path Level Guide' => [
                'nullable',
                'string',
                'max:255',

                // Basic structure: "A > B > C"
                'regex:/^[^>]+( > [^>]+)*$/',

                // Custom validation
                function ($attribute, $value, $fail) {

                    $segments = collect(explode('>', $value))
                        ->map(fn($item) => trim($item));

                    // ❌ Empty segments check
                    if ($segments->contains(fn($s) => $s === '')) {
                        $fail('The path contains empty segments (e.g., "A > > B").');
                        return;
                    }

                    // ❌ Optional: Depth limit (e.g., max 10 levels)
                    if ($segments->count() > 10) {
                        $fail('The path exceeds the maximum allowed depth of 10 levels.');
                        return;
                    }

                    // ✅ Hierarchical existence check
                    $parentId = null;
                    $currentPath = '';

                    foreach ($segments as $segment) {

                        $currentPath = $currentPath
                            ? $currentPath . ' > ' . $segment
                            : $segment;

                        // 1. Check cache first (important for same import batch)
                        if (isset($this->categoryPathCache[$currentPath])) {
                            $parentId = $this->categoryPathCache[$currentPath]->id;
                            continue;
                        }

                        // 2. Check database
                        $exists = Category::where('organization_id', $this->organization->id)
                            ->where('name', $segment)
                            ->where('parent_id', $parentId)
                            ->exists();

                        if (!$exists) {
                            $fail("The path segment '{$segment}' does not exist under its expected parent.");
                            return;
                        }

                        // Update parentId for next level
                        $parent = Category::where('organization_id', $this->organization->id)
                            ->where('name', $segment)
                            ->where('parent_id', $parentId)
                            ->first();

                        $parentId = $parent?->id;
                    }
                },
            ],
            'Description' => ['nullable', 'string', 'max:255'],
            'Color' => ['required', 'regex:/^#[0-9a-fA-F]{6}$/'],
            // 'Parent' => [
            //     'nullable', 
            //     'exists:categories,user_code'
            // ],
        ];
    }

    public function customValidationMessages(): array
    {
        return [
            'Category Name.required' => 'The category name is required.',
            'Category Name.string' => 'The category name must be a valid text.',
            'Category Name.max' => 'The category name must not exceed 30 characters.',

            'Code.required' => 'The Code is required.',
            'Code.alpha_num' => 'The Code must be a valid text.',
            'Code.max' => 'The Code must not exceed 30 characters.',
            'Code.unique' => 'The Code has already been taken.',

            'Path Level Guide.required' => 'The path is required.',
            'Path Level Guide.regex' => 'The path format must be like "A > B > C" with proper spacing.',
            'Path Level Guide.max' => 'The path must not exceed 255 characters.',

            'Description.string' => 'The description must be a valid text.',
            'Description.max' => 'The description has reached maximum characters.',

            'Color.required' => 'A color is required for the category.',
            'Color.regex' => 'The color must be a valid hex code (e.g., #206bc4).',

            // 'Parent.exists' => 'The parent category does not exist.',
        ];
    }

    public function chunkSize(): int
    {
        return 1000;
    }

    public function uniqueBy()
    {
        return 'user_code';
    }
}
