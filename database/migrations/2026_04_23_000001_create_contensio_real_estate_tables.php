<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('contensio_real_estate_listings', function (Blueprint $table) {
            $table->id();
            $table->string('title', 200);
            $table->string('slug', 220)->unique();
            $table->text('description')->nullable();
            $table->enum('listing_type', ['sale', 'rent'])->default('sale')->index();
            $table->enum('property_type', ['house', 'apartment', 'land', 'office', 'commercial', 'other'])->default('house')->index();
            $table->decimal('price', 14, 2)->nullable();
            $table->string('currency', 3)->default('USD');
            $table->enum('price_period', ['total', 'month', 'week', 'day'])->default('total')
                  ->comment('For rentals: billing period. For sale: total.');

            $table->unsignedSmallInteger('bedrooms')->nullable();
            $table->unsignedSmallInteger('bathrooms')->nullable();
            $table->unsignedInteger('area')->nullable();
            $table->enum('area_unit', ['sqm', 'sqft'])->default('sqm');
            $table->unsignedSmallInteger('year_built')->nullable();

            $table->string('address', 255)->nullable();
            $table->string('city', 120)->nullable()->index();
            $table->string('region', 120)->nullable();
            $table->string('country', 120)->nullable();
            $table->string('postal_code', 20)->nullable();
            $table->decimal('latitude', 10, 7)->nullable();
            $table->decimal('longitude', 10, 7)->nullable();

            $table->json('amenities')->nullable();

            $table->string('agent_name', 150)->nullable();
            $table->string('agent_email', 200)->nullable();
            $table->string('agent_phone', 50)->nullable();

            $table->enum('status', ['draft', 'active', 'sold', 'rented', 'inactive'])->default('draft')->index();
            $table->boolean('is_featured')->default(false)->index();
            $table->unsignedInteger('views_count')->default(0);
            $table->timestamps();

            $table->index(['listing_type', 'status']);
            $table->index(['property_type', 'status']);
        });

        Schema::create('contensio_real_estate_images', function (Blueprint $table) {
            $table->id();
            $table->foreignId('listing_id')->constrained('contensio_real_estate_listings')->cascadeOnDelete();
            $table->string('url', 500);
            $table->string('caption', 255)->nullable();
            $table->unsignedSmallInteger('sort_order')->default(0);
            $table->timestamps();

            $table->index(['listing_id', 'sort_order']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('contensio_real_estate_images');
        Schema::dropIfExists('contensio_real_estate_listings');
    }
};
