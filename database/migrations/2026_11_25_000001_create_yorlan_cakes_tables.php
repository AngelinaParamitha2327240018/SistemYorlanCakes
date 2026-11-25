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
        // 1. users
        Schema::create('users', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('email')->unique();
            $table->string('whatsapp')->nullable();
            $table->string('password');
            $table->enum('role', ['pelanggan', 'admin', 'pemilik'])->default('pelanggan');
            $table->boolean('is_active')->default(true);
            $table->rememberToken();
            $table->timestamps();
        });

        // password reset tokens & sessions (standard Laravel)
        Schema::create('password_reset_tokens', function (Blueprint $table) {
            $table->string('email')->primary();
            $table->string('token');
            $table->timestamp('created_at')->nullable();
        });

        Schema::create('sessions', function (Blueprint $table) {
            $table->string('id')->primary();
            $table->foreignId('user_id')->nullable()->index();
            $table->string('ip_address', 45)->nullable();
            $table->text('user_agent')->nullable();
            $table->longText('payload');
            $table->integer('last_activity')->index();
        });

        // 2. customer_profiles
        Schema::create('customer_profiles', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained('users')->onDelete('cascade');
            $table->text('default_address')->nullable();
            $table->text('notes')->nullable();
            $table->timestamps();
        });

        // 3. cake_bases
        Schema::create('cake_bases', function (Blueprint $table) {
            $table->id();
            $table->string('name'); // Lapis Surabaya, Black Forest, Brownies
            $table->text('description')->nullable();
            $table->boolean('is_active')->default(true);
            $table->timestamps();
            $table->softDeletes();
        });

        // 4. cake_sizes
        Schema::create('cake_sizes', function (Blueprint $table) {
            $table->id();
            $table->string('name'); // misal: Diameter 18 cm, Diameter 20 cm
            $table->integer('diameter_cm');
            $table->boolean('is_active')->default(true);
            $table->timestamps();
            $table->softDeletes();
        });

        // 5. cake_heights
        Schema::create('cake_heights', function (Blueprint $table) {
            $table->id();
            $table->string('name'); // Standar, Tinggi
            $table->decimal('extra_cost', 12, 2)->default(0);
            $table->timestamps();
            $table->softDeletes();
        });

        // 6. base_prices
        Schema::create('base_prices', function (Blueprint $table) {
            $table->id();
            $table->foreignId('cake_base_id')->constrained('cake_bases')->onDelete('cascade');
            $table->foreignId('cake_size_id')->constrained('cake_sizes')->onDelete('cascade');
            $table->decimal('price', 12, 2);
            $table->timestamps();
            $table->unique(['cake_base_id', 'cake_size_id']);
        });

        // 7. design_samples
        Schema::create('design_samples', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->text('description')->nullable();
            $table->string('image_path')->nullable();
            $table->boolean('is_active')->default(true);
            $table->timestamps();
            $table->softDeletes();
        });

        // 8. orders
        Schema::create('orders', function (Blueprint $table) {
            $table->id();
            $table->string('order_no')->unique(); // YC-YYYYMMDD-0001
            $table->foreignId('user_id')->constrained('users')->onDelete('cascade');
            $table->foreignId('cake_base_id')->constrained('cake_bases');
            $table->foreignId('cake_size_id')->constrained('cake_sizes');
            $table->foreignId('cake_height_id')->constrained('cake_heights');
            $table->foreignId('design_sample_id')->nullable()->constrained('design_samples')->nullOnDelete();
            $table->string('text_on_cake')->nullable();
            $table->string('candle_number')->nullable();
            $table->date('pickup_date');
            $table->time('pickup_time');
            $table->enum('method', ['pickup', 'delivery'])->default('pickup');
            $table->text('delivery_address')->nullable();
            $table->text('customer_note')->nullable();
            $table->enum('status', [
                'waiting_price',
                'waiting_price_approval',
                'waiting_dp',
                'waiting_dp_verification',
                'in_production',
                'ready',
                'cancelled',
                'expired'
            ])->default('waiting_price');
            $table->boolean('decor_final_stage')->default(false);
            $table->dateTime('status_deadline_at')->nullable();
            $table->string('idempotency_key')->unique();
            $table->timestamps();
            $table->softDeletes();

            $table->index(['status', 'pickup_date']);
        });

        // 9. order_references
        Schema::create('order_references', function (Blueprint $table) {
            $table->id();
            $table->foreignId('order_id')->constrained('orders')->onDelete('cascade');
            $table->string('path'); // private storage path
            $table->string('thumbnail_path')->nullable();
            $table->string('caption')->nullable();
            $table->timestamps();
        });

        // 10. price_offers
        Schema::create('price_offers', function (Blueprint $table) {
            $table->id();
            $table->foreignId('order_id')->constrained('orders')->onDelete('cascade');
            $table->decimal('cake_price', 12, 2);
            $table->decimal('ornament_cost', 12, 2)->default(0);
            $table->decimal('total', 12, 2);
            $table->tinyInteger('complexity_points')->default(1); // 1, 2, 3
            $table->enum('status', ['sent', 'approved', 'rejected'])->default('sent');
            $table->foreignId('sent_by')->nullable()->constrained('users')->nullOnDelete();
            $table->dateTime('sent_at');
            $table->dateTime('answered_at')->nullable();
            $table->timestamps();
        });

        // 11. order_agreements
        Schema::create('order_agreements', function (Blueprint $table) {
            $table->id();
            $table->foreignId('order_id')->constrained('orders')->onDelete('cascade');
            $table->foreignId('price_offer_id')->constrained('price_offers')->onDelete('cascade');
            $table->json('snapshot_json');
            $table->dateTime('agreed_at');
            $table->string('ip_address')->nullable();
            $table->timestamps();
        });

        // 12. dp_payments
        Schema::create('dp_payments', function (Blueprint $table) {
            $table->id();
            $table->foreignId('order_id')->constrained('orders')->onDelete('cascade');
            $table->decimal('amount', 12, 2);
            $table->string('proof_path'); // private storage
            $table->enum('status', ['pending', 'verified', 'rejected'])->default('pending');
            $table->text('reject_reason')->nullable();
            $table->dateTime('uploaded_at');
            $table->foreignId('verified_by')->nullable()->constrained('users')->nullOnDelete();
            $table->dateTime('verified_at')->nullable();
            $table->timestamps();
        });

        // 13. daily_quotas
        Schema::create('daily_quotas', function (Blueprint $table) {
            $table->id();
            $table->date('quota_date')->unique();
            $table->integer('capacity_points')->default(20);
            $table->timestamps();

            $table->index('quota_date');
        });

        // 14. quota_holds
        Schema::create('quota_holds', function (Blueprint $table) {
            $table->id();
            $table->foreignId('order_id')->unique()->constrained('orders')->onDelete('cascade');
            $table->date('quota_date');
            $table->integer('points');
            $table->enum('status', ['held', 'permanent', 'released'])->default('held');
            $table->dateTime('held_at');
            $table->dateTime('released_at')->nullable();
            $table->timestamps();

            $table->index(['quota_date', 'status']);
        });

        // 15. order_status_logs
        Schema::create('order_status_logs', function (Blueprint $table) {
            $table->id();
            $table->foreignId('order_id')->constrained('orders')->onDelete('cascade');
            $table->string('from_status')->nullable();
            $table->string('to_status');
            $table->text('note')->nullable();
            $table->foreignId('actor_id')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamp('created_at')->useCurrent();
        });

        // 16. order_changes
        Schema::create('order_changes', function (Blueprint $table) {
            $table->id();
            $table->foreignId('order_id')->constrained('orders')->onDelete('cascade');
            $table->string('summary');
            $table->json('old_value_json');
            $table->json('new_value_json');
            $table->foreignId('changed_by')->constrained('users');
            $table->dateTime('changed_at');
        });

        // 17. production_ornaments
        Schema::create('production_ornaments', function (Blueprint $table) {
            $table->id();
            $table->foreignId('order_id')->constrained('orders')->onDelete('cascade');
            $table->string('name');
            $table->integer('qty')->default(1);
            $table->text('note')->nullable();
            $table->timestamps();
        });

        // 18. recap_prints
        Schema::create('recap_prints', function (Blueprint $table) {
            $table->id();
            $table->date('recap_date');
            $table->foreignId('printed_by')->constrained('users');
            $table->dateTime('printed_at');
            $table->integer('order_count')->default(0);
            $table->integer('version')->default(1);
            $table->timestamps();
        });

        // 19. settings
        Schema::create('settings', function (Blueprint $table) {
            $table->id();
            $table->string('key')->unique();
            $table->text('value')->nullable();
            $table->timestamps();
        });

        // 20. activity_logs
        Schema::create('activity_logs', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->nullable()->constrained('users')->nullOnDelete();
            $table->string('action');
            $table->string('module');
            $table->text('description')->nullable();
            $table->string('ip_address')->nullable();
            $table->timestamp('created_at')->useCurrent();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('activity_logs');
        Schema::dropIfExists('settings');
        Schema::dropIfExists('recap_prints');
        Schema::dropIfExists('production_ornaments');
        Schema::dropIfExists('order_changes');
        Schema::dropIfExists('order_status_logs');
        Schema::dropIfExists('quota_holds');
        Schema::dropIfExists('daily_quotas');
        Schema::dropIfExists('dp_payments');
        Schema::dropIfExists('order_agreements');
        Schema::dropIfExists('price_offers');
        Schema::dropIfExists('order_references');
        Schema::dropIfExists('orders');
        Schema::dropIfExists('design_samples');
        Schema::dropIfExists('base_prices');
        Schema::dropIfExists('cake_heights');
        Schema::dropIfExists('cake_sizes');
        Schema::dropIfExists('cake_bases');
        Schema::dropIfExists('customer_profiles');
        Schema::dropIfExists('sessions');
        Schema::dropIfExists('password_reset_tokens');
        Schema::dropIfExists('users');
    }
};
