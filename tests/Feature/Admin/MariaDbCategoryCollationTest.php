<?php

namespace Tests\Feature\Admin;

use App\Models\Category;
use App\Models\User;
use Illuminate\Database\QueryException;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Tests\TestCase;

class MariaDbCategoryCollationTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        if (! in_array(DB::connection()->getDriverName(), ['mysql', 'mariadb'], true)) {
            $this->markTestSkipped(
                'Requires MariaDB integration; SQLite does not implement utf8mb4_unicode_ci semantics.'
            );
        }
    }

    public function test_case_variants_are_rejected_by_validation(): void
    {
        $this->assertDuplicateNameRejected('Coffee', 'coffee');
    }

    public function test_accent_variants_are_rejected_by_validation(): void
    {
        $this->assertDuplicateNameRejected('cafe', 'café');
    }

    public function test_database_unique_index_rejects_case_and_accent_variants(): void
    {
        Category::create(['name' => 'Café']);

        try {
            DB::table('categories')->insert([
                'name' => 'CAFE',
                'created_at' => now(),
                'updated_at' => now(),
            ]);

            $this->fail('The MariaDB collation should reject a case/accent variant.');
        } catch (QueryException $exception) {
            $this->assertSame('23000', $exception->errorInfo[0] ?? null);
            $this->assertSame(1062, (int) ($exception->errorInfo[1] ?? 0));
        }
    }

    private function assertDuplicateNameRejected(string $existingName, string $submittedName): void
    {
        Category::create(['name' => $existingName]);

        $this->actingAs(User::factory()->create())
            ->from(route('admin.categories.create'))
            ->post(route('admin.categories.store'), ['name' => $submittedName])
            ->assertRedirect(route('admin.categories.create'))
            ->assertSessionHasErrors('name');
    }
}
