<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        $driver = DB::connection()->getDriverName();
        $usesMySql = in_array($driver, ['mysql', 'mariadb'], true);

        Schema::create('categories', function (Blueprint $table) use ($usesMySql): void {
            if ($usesMySql) {
                $table->engine('InnoDB');
                $table->charset('utf8mb4');
                $table->collation('utf8mb4_unicode_ci');
            }

            $table->id();

            $name = $table->string('name', 100);

            if ($usesMySql) {
                $name->collation('utf8mb4_unicode_ci');
            }

            $name->unique();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('categories');
    }
};
