<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('orders', function (Blueprint $table) {
            if (! Schema::hasColumn('orders', 'customer_name')) {
                $table->string('customer_name')->nullable()->after('invoice_number');
            }
            if (! Schema::hasColumn('orders', 'customer_number')) {
                $table->string('customer_number', 50)->nullable()->after('customer_name');
            }
            if (! Schema::hasColumn('orders', 'fiscal_info')) {
                $table->text('fiscal_info')->nullable()->after('customer_number');
            }
            if (! Schema::hasColumn('orders', 'ordered_at')) {
                $table->dateTime('ordered_at')->nullable()->after('fiscal_info');
            }
            if (! Schema::hasColumn('orders', 'delivery_address')) {
                $table->string('delivery_address')->nullable()->after('ordered_at');
            }
            if (! Schema::hasColumn('orders', 'notes')) {
                $table->text('notes')->nullable()->after('delivery_address');
            }
            if (! Schema::hasColumn('orders', 'deleted_at')) {
                $table->softDeletes();
            }

            // Permite órdenes de clientes/empresas que no tienen cuenta de usuario
            $table->unsignedBigInteger('user_id')->nullable()->change();

            // Asegura que status acepte: Ordered, In process, In route, Delivered
            $table->string('status', 30)->default('Ordered')->change();
        });
    }

    public function down(): void
    {
        Schema::table('orders', function (Blueprint $table) {$columns = array_filter(
                ['customer_name', 'customer_number', 'fiscal_info', 'ordered_at', 'delivery_address', 'notes'],
                fn (string $col) => Schema::hasColumn('orders',$col)
            );

            if (! empty($columns)) {
                $table->dropColumn($columns);
            }
        });
    }
};