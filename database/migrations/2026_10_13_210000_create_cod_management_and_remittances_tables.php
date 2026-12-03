<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        // 1. Add COD credit limit to users table
        Schema::table('users', function (Blueprint $table) {
            if (!Schema::hasColumn('users', 'cod_limit')) {
                $table->decimal('cod_limit', 15, 2)->default(5000000)->after('role');
            }
        });

        // 2. Add COD and Shipper fields to orders table
        Schema::table('orders', function (Blueprint $table) {
            if (!Schema::hasColumn('orders', 'shipper_id')) {
                $table->foreignId('shipper_id')->nullable()->after('user_id')->constrained('users')->onDelete('set null');
            }
            if (!Schema::hasColumn('orders', 'cod_received_type')) {
                $table->string('cod_received_type')->nullable()->after('payment_method'); // 'cash', 'payos', 'bank_transfer'
            }
            if (!Schema::hasColumn('orders', 'cod_collected_at')) {
                $table->timestamp('cod_collected_at')->nullable()->after('cod_received_type');
            }
            if (!Schema::hasColumn('orders', 'cod_reconciled_at')) {
                $table->timestamp('cod_reconciled_at')->nullable()->after('cod_collected_at');
            }
        });

        // 3. Create COD Remittances (Bảng kê nộp tiền COD / Chốt ca) table
        if (!Schema::hasTable('cod_remittances')) {
            Schema::create('cod_remittances', function (Blueprint $table) {
                $table->id();
                $table->string('remittance_code')->unique();
                $table->foreignId('shipper_id')->constrained('users')->onDelete('cascade');
                $table->decimal('total_amount', 15, 2);
                $table->json('order_ids');
                $table->integer('orders_count')->default(0);
                $table->string('payment_method')->default('bank_transfer'); // 'bank_transfer', 'cash'
                $table->string('proof_image')->nullable();
                $table->text('note')->nullable();
                $table->string('status')->default('pending'); // 'pending', 'approved', 'rejected'
                $table->foreignId('approved_by')->nullable()->constrained('users')->onDelete('set null');
                $table->timestamp('approved_at')->nullable();
                $table->text('admin_note')->nullable();
                $table->timestamps();
            });
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('cod_remittances');

        Schema::table('orders', function (Blueprint $table) {
            if (Schema::hasColumn('orders', 'shipper_id')) {
                $table->dropForeign(['shipper_id']);
                $table->dropColumn(['shipper_id', 'cod_received_type', 'cod_collected_at', 'cod_reconciled_at']);
            }
        });

        Schema::table('users', function (Blueprint $table) {
            if (Schema::hasColumn('users', 'cod_limit')) {
                $table->dropColumn('cod_limit');
            }
        });
    }
};
