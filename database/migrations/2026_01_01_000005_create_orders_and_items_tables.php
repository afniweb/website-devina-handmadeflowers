<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::create('orders', function (Blueprint $table) {
            $table->id();
            $table->string('order_code', 40)->unique();
            $table->foreignId('user_id')->constrained()->restrictOnDelete();
            $table->string('recipient_name', 150);
            $table->string('recipient_phone', 30);
            $table->text('shipping_address');
            $table->string('shipping_district', 120);
            $table->string('shipping_city', 120);
            $table->string('shipping_note', 255)->nullable();
            $table->enum('shipping_method', ['kurir_toko', 'ambil_ditempat', 'ekspedisi'])->default('kurir_toko');
            $table->enum('payment_method', ['transfer_bank', 'qris', 'cod'])->default('transfer_bank');
            $table->text('order_note')->nullable();
            $table->unsignedBigInteger('subtotal');
            $table->unsignedBigInteger('shipping_cost')->default(0);
            $table->unsignedBigInteger('total_amount');
            $table->unsignedBigInteger('total_cost')->default(0);
            $table->enum('status', ['pending', 'arranging', 'delivering', 'completed', 'cancelled'])
                ->default('pending')
                ->index();
            $table->timestamp('whatsapp_sent_at')->nullable();
            $table->boolean('is_archived')->default(false)->index();
            $table->timestamps();
            $table->softDeletes();
        });

        Schema::create('order_items', function (Blueprint $table) {
            $table->id();
            $table->foreignId('order_id')->constrained()->cascadeOnDelete();
            $table->foreignId('product_id')->nullable()->constrained()->nullOnDelete();
            $table->string('product_name', 180);
            $table->string('product_image')->nullable();
            $table->unsignedBigInteger('unit_price');
            $table->unsignedBigInteger('unit_cost')->default(0);
            $table->string('size', 40)->default('Medium');
            $table->string('ribbon_color', 60)->default('Cream Ivory');
            $table->text('greeting_card_note')->nullable();
            $table->unsignedInteger('quantity');
            $table->unsignedBigInteger('subtotal');
            $table->timestamps();
        });

        Schema::create('order_status_histories', function (Blueprint $table) {
            $table->id();
            $table->foreignId('order_id')->constrained()->cascadeOnDelete();
            $table->foreignId('changed_by')->nullable()->constrained('users')->nullOnDelete();
            $table->string('from_status', 30)->nullable();
            $table->string('to_status', 30);
            $table->string('note', 255)->nullable();
            $table->boolean('whatsapp_notified')->default(false);
            $table->timestamps();
        });
    }

    public function down()
    {
        Schema::dropIfExists('order_status_histories');
        Schema::dropIfExists('order_items');
        Schema::dropIfExists('orders');
    }
};
