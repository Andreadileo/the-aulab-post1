<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::table('work_requests', function (Blueprint $table) {
            if (!Schema::hasColumn('work_requests', 'name')) {
                $table->string('name')->after('id');
            }
            if (!Schema::hasColumn('work_requests', 'email')) {
                $table->string('email')->after('name');
            }
            if (!Schema::hasColumn('work_requests', 'role')) {
                // se preferisci enum, cambialo a ->enum('role', ['Writer','Revisor'])
                $table->string('role', 20)->after('email');
            }
            if (!Schema::hasColumn('work_requests', 'message')) {
                $table->text('message')->after('role');
            }
            if (!Schema::hasColumn('work_requests', 'cv_path')) {
                $table->string('cv_path')->nullable()->after('message');
            }
        });
    }

    public function down(): void
    {
        Schema::table('work_requests', function (Blueprint $table) {
            if (Schema::hasColumn('work_requests', 'cv_path'))   $table->dropColumn('cv_path');
            if (Schema::hasColumn('work_requests', 'message'))   $table->dropColumn('message');
            if (Schema::hasColumn('work_requests', 'role'))      $table->dropColumn('role');
            if (Schema::hasColumn('work_requests', 'email'))     $table->dropColumn('email');
            if (Schema::hasColumn('work_requests', 'name'))      $table->dropColumn('name');
        });
    }
};
