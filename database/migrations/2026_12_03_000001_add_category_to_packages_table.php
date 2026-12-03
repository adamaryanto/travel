<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('packages', function (Blueprint $table) {
            $table->string('category', 20)->nullable()->after('country');
        });

        DB::table('packages')->where('country', 'Indonesia')->update(['category' => 'inbound']);
        DB::table('packages')->where('country', '!=', 'Indonesia')->update(['category' => 'outbound']);
    }

    public function down(): void
    {
        Schema::table('packages', function (Blueprint $table) {
            $table->dropColumn('category');
        });
    }
};
