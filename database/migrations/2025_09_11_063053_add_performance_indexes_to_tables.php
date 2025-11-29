<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        $notaDinasIndexExists = DB::table(DB::raw('information_schema.statistics'))
            ->whereRaw('table_schema = schema()')
            ->where('table_name', 'nota_dinas_details')
            ->where('index_name', 'idx_nota_dinas_details_compound')
            ->exists();
        if (!$notaDinasIndexExists) {
            Schema::table('nota_dinas_details', function (Blueprint $table) {
                $table->index(['nota_dinas_id', 'jenis_pengeluaran', 'vendor_id'], 'idx_nota_dinas_details_compound');
            });
        }

        $expensesIndexExists = DB::table(DB::raw('information_schema.statistics'))
            ->whereRaw('table_schema = schema()')
            ->where('table_name', 'expenses')
            ->where('index_name', 'idx_expenses_order_detail')
            ->exists();
        if (!$expensesIndexExists) {
            Schema::table('expenses', function (Blueprint $table) {
                $table->index(['order_id', 'nota_dinas_detail_id'], 'idx_expenses_order_detail');
            });
        }

        $ordersIndexExists = DB::table(DB::raw('information_schema.statistics'))
            ->whereRaw('table_schema = schema()')
            ->where('table_name', 'orders')
            ->where('index_name', 'idx_orders_status_dates')
            ->exists();
        if (!$ordersIndexExists) {
            Schema::table('orders', function (Blueprint $table) {
                $table->index(['status', 'closing_date', 'created_at'], 'idx_orders_status_dates');
            });
        }

        if (Schema::hasTable('data_pembayarans')) {
            Schema::table('data_pembayarans', function (Blueprint $table) {
                $table->index(['order_id', 'tgl_bayar'], 'idx_data_pembayaran_order');
            });
        }

        $productsIndexExists = DB::table(DB::raw('information_schema.statistics'))
            ->whereRaw('table_schema = schema()')
            ->where('table_name', 'products')
            ->where('index_name', 'idx_products_price_fields')
            ->exists();
        if (!$productsIndexExists) {
            Schema::table('products', function (Blueprint $table) {
                $table->index(['product_price', 'pengurangan'], 'idx_products_price_fields');
            });
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        $notaDinasIndexExists = DB::table(DB::raw('information_schema.statistics'))
            ->whereRaw('table_schema = schema()')
            ->where('table_name', 'nota_dinas_details')
            ->where('index_name', 'idx_nota_dinas_details_compound')
            ->exists();
        if ($notaDinasIndexExists) {
            Schema::table('nota_dinas_details', function (Blueprint $table) {
                $table->dropIndex('idx_nota_dinas_details_compound');
            });
        }

        $expensesIndexExists = DB::table(DB::raw('information_schema.statistics'))
            ->whereRaw('table_schema = schema()')
            ->where('table_name', 'expenses')
            ->where('index_name', 'idx_expenses_order_detail')
            ->exists();
        if ($expensesIndexExists) {
            Schema::table('expenses', function (Blueprint $table) {
                $table->dropIndex('idx_expenses_order_detail');
            });
        }

        $ordersIndexExists = DB::table(DB::raw('information_schema.statistics'))
            ->whereRaw('table_schema = schema()')
            ->where('table_name', 'orders')
            ->where('index_name', 'idx_orders_status_dates')
            ->exists();
        if ($ordersIndexExists) {
            Schema::table('orders', function (Blueprint $table) {
                $table->dropIndex('idx_orders_status_dates');
            });
        }

        if (Schema::hasTable('data_pembayarans')) {
            Schema::table('data_pembayarans', function (Blueprint $table) {
                $table->dropIndex('idx_data_pembayaran_order');
            });
        }
    
        $productsIndexExists = DB::table(DB::raw('information_schema.statistics'))
            ->whereRaw('table_schema = schema()')
            ->where('table_name', 'products')
            ->where('index_name', 'idx_products_price_fields')
            ->exists();
        if ($productsIndexExists) {
            Schema::table('products', function (Blueprint $table) {
                $table->dropIndex('idx_products_price_fields');
            });
        }
    }
};
