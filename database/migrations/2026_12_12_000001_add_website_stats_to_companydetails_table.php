<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('companydetails', function (Blueprint $table) {
            $table->unsignedInteger('stat_projects_completed')->nullable()->after('working_hours_sunday');
            $table->unsignedInteger('stat_happy_clients')->nullable()->after('stat_projects_completed');
            $table->unsignedInteger('stat_years_experience')->nullable()->after('stat_happy_clients');
            $table->string('stat_support_label', 20)->nullable()->after('stat_years_experience');
        });
    }

    public function down(): void
    {
        Schema::table('companydetails', function (Blueprint $table) {
            $table->dropColumn([
                'stat_projects_completed',
                'stat_happy_clients',
                'stat_years_experience',
                'stat_support_label',
            ]);
        });
    }
};
