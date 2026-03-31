<?php

declare(strict_types=1);

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class () extends Migration {
    public function up(): void
    {
        Schema::table('roles', static function (Blueprint $table): void {
            if (!Schema::hasColumn('roles', 'keycloak_role_name')) {
                $table->string('keycloak_role_name')->nullable()->after('name');
            }

            if (!Schema::hasColumn('roles', 'ldap_group_cn')) {
                $table->string('ldap_group_cn')->nullable()->after('keycloak_role_name');
            }
        });
    }

    public function down(): void
    {
        Schema::table('roles', static function (Blueprint $table): void {
            if (Schema::hasColumn('roles', 'keycloak_role_name')) {
                $table->dropColumn('keycloak_role_name');
            }

            if (Schema::hasColumn('roles', 'ldap_group_cn')) {
                $table->dropColumn('ldap_group_cn');
            }
        });
    }
};
