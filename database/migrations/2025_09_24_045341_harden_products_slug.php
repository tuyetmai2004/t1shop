<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

return new class extends Migration {
    public function up(): void
    {
        // 1) Thêm cột slug nếu CHƯA có (nullable tạm để backfill)
        if (! Schema::hasColumn('products', 'slug')) {
            Schema::table('products', function (Blueprint $table) {
                $table->string('slug')->nullable()->after('name');
            });
        }

        // 2) Backfill slug cho bản ghi trống/null (chống trùng)
        DB::table('products')
            ->select('id', 'name', 'slug')
            ->orderBy('id')
            ->chunk(500, function ($rows) {
                foreach ($rows as $r) {
                    if (! $r->slug) {
                        $base = Str::slug($r->name ?: "sp-{$r->id}");
                        $slug = $base !== '' ? $base : "sp-{$r->id}";
                        $i = 1;

                        // đảm bảo duy nhất
                        while (
                            DB::table('products')
                                ->where('slug', $slug)
                                ->where('id', '!=', $r->id)
                                ->exists()
                        ) {
                            $slug = $base.'-'.$i++;
                        }

                        DB::table('products')
                            ->where('id', $r->id)
                            ->update(['slug' => $slug]);
                    }
                }
            });

        // 3) Ép NOT NULL (tránh cần doctrine/dbal)
        //    Điều chỉnh độ dài nếu khác VARCHAR(255)
        DB::statement('ALTER TABLE products MODIFY slug VARCHAR(255) NOT NULL');

        // 4) Thêm UNIQUE INDEX cho slug (nếu chưa có)
        $uniqueExists = DB::table('information_schema.statistics')
            ->where('table_schema', DB::raw('DATABASE()'))
            ->where('table_name', 'products')
            ->where('index_name', 'products_slug_unique')
            ->exists();

        // Cũng kiểm tra nếu đã có bất kỳ unique index nào khác trên cột slug
        $anyUniqueOnSlug = DB::table('information_schema.statistics')
            ->where('table_schema', DB::raw('DATABASE()'))
            ->where('table_name', 'products')
            ->where('column_name', 'slug')
            ->where('non_unique', 0) // 0 = unique
            ->exists();

        if (! $uniqueExists && ! $anyUniqueOnSlug) {
            DB::statement('CREATE UNIQUE INDEX products_slug_unique ON products (slug)');
        }

        // 5) Thêm index phụ (featured, price) nếu chưa có
        $fpIndexExists = DB::table('information_schema.statistics')
            ->where('table_schema', DB::raw('DATABASE()'))
            ->where('table_name', 'products')
            ->where('index_name', 'products_featured_price_index')
            ->exists();

        if (! $fpIndexExists) {
            DB::statement('CREATE INDEX products_featured_price_index ON products (featured, price)');
        }
    }

    public function down(): void
    {
        // 1) Drop UNIQUE & index phụ nếu tồn tại
        $dropIfExists = function (string $name) {
            $exists = DB::table('information_schema.statistics')
                ->where('table_schema', DB::raw('DATABASE()'))
                ->where('table_name', 'products')
                ->where('index_name', $name)
                ->exists();
            if ($exists) {
                DB::statement("DROP INDEX {$name} ON products");
            }
        };

        $dropIfExists('products_slug_unique');
        $dropIfExists('products_featured_price_index');

        // 2) Cho phép NULL lại nếu muốn rollback mềm
        //    (không xoá cột để tránh mất dữ liệu)
        DB::statement('ALTER TABLE products MODIFY slug VARCHAR(255) NULL');
    }
};
