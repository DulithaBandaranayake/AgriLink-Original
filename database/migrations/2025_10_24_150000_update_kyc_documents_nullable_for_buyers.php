<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('kyc_documents', function (Blueprint $table) {
            // allow farmer-specific columns to be nullable so buyers can have a single kyc_document_path
            if (Schema::hasColumn('kyc_documents', 'id_document_path')) {
                $table->string('id_document_path')->nullable()->change();
            }
            if (Schema::hasColumn('kyc_documents', 'proof_of_address_path')) {
                $table->string('proof_of_address_path')->nullable()->change();
            }

            if (! Schema::hasColumn('kyc_documents', 'kyc_document_path')) {
                $table->string('kyc_document_path')->nullable()->after('proof_of_address_path');
            }
        });
    }

    public function down(): void
    {
        Schema::table('kyc_documents', function (Blueprint $table) {
            if (Schema::hasColumn('kyc_documents', 'kyc_document_path')) {
                $table->dropColumn('kyc_document_path');
            }
            // revert nullable -> string not null (only if safe)
            // Note: reversing change to not-null may fail if nulls exist; keep nullable to be safe.
        });
    }
};
