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
        // 1. Create Native PostgreSQL ENUM Types
        DB::statement("CREATE TYPE listing_type AS ENUM ('vente', 'don', 'echange')");
        DB::statement("CREATE TYPE listing_status AS ENUM ('en_attente', 'publie', 'reserve', 'vendu', 'rejete', 'archive')");
        DB::statement("CREATE TYPE report_status AS ENUM ('ouvert', 'traite', 'ignore')");

        // 2. Listings Table
        Schema::create('listings', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained('users')->onDelete('cascade');
            $table->string('title', 120);
            $table->text('description')->nullable();
            $table->decimal('price', 8, 2)->nullable();
            
            // We use raw columns for native ENUMs to ensure compatibility
            $table->timestamps();
        });

        DB::statement("ALTER TABLE listings ADD COLUMN type listing_type NOT NULL");
        DB::statement("ALTER TABLE listings ADD COLUMN status listing_status DEFAULT 'en_attente'");

        // Full-text search vector (Generated Column)
        DB::statement("ALTER TABLE listings ADD COLUMN search_vector tsvector GENERATED ALWAYS AS (
            to_tsvector('french', coalesce(title, '') || ' ' || coalesce(description, ''))
        ) STORED");

        Schema::table('listings', function (Blueprint $table) {
            $table->integer('views_count')->default(0);
            $table->text('rejection_reason')->nullable();
            $table->timestamp('archived_at')->nullable();
            $table->softDeletes();
        });

        // 3. Listing Photos
        Schema::create('listing_photos', function (Blueprint $table) {
            $table->id();
            $table->foreignId('listing_id')->constrained('listings')->onDelete('cascade');
            $table->string('path');
            $table->smallInteger('order');
            $table->timestamps();
        });

        // 4. Conversations
        Schema::create('conversations', function (Blueprint $table) {
            $table->id();
            $table->foreignId('listing_id')->constrained('listings')->onDelete('cascade');
            $table->foreignId('buyer_id')->constrained('users')->onDelete('cascade');
            $table->foreignId('seller_id')->constrained('users')->onDelete('cascade');
            $table->timestamp('last_message_at')->nullable();
            $table->unique(['listing_id', 'buyer_id', 'seller_id']);
            $table->timestamps();
        });

        // 5. Messages
        Schema::create('messages', function (Blueprint $table) {
            $table->id();
            $table->foreignId('conversation_id')->constrained('conversations')->onDelete('cascade');
            $table->foreignId('sender_id')->constrained('users')->onDelete('cascade');
            $table->text('body');
            $table->timestamp('read_at')->nullable();
            $table->timestamps();
        });

        // 6. Favorites
        Schema::create('favorites', function (Blueprint $table) {
            $table->foreignId('user_id')->constrained('users')->onDelete('cascade');
            $table->foreignId('listing_id')->constrained('listings')->onDelete('cascade');
            $table->primary(['user_id', 'listing_id']);
            $table->timestamps();
        });

        // 7. Reports
        Schema::create('reports', function (Blueprint $table) {
            $table->id();
            $table->foreignId('listing_id')->constrained('listings')->onDelete('cascade');
            $table->foreignId('reporter_id')->constrained('users')->onDelete('cascade');
            $table->string('reason');
            $table->text('moderator_note')->nullable();
            $table->unique(['listing_id', 'reporter_id']);
            $table->timestamps();
        });

        DB::statement("ALTER TABLE reports ADD COLUMN status report_status DEFAULT 'ouvert'");

        // 8. Moderation Logs
        Schema::create('moderation_logs', function (Blueprint $table) {
            $table->id();
            $table->foreignId('moderator_id')->constrained('users')->onDelete('cascade');
            $table->string('target_type', 50); // listing | user | report
            $table->bigInteger('target_id');
            $table->string('action', 50); // valide | rejete | masque | banni | archive
            $table->text('note')->nullable();
            $table->timestamps();
        });

        // 9. Indexes & Column fixes
        DB::statement('ALTER TABLE users ALTER COLUMN preferences TYPE jsonb USING preferences::jsonb');
        DB::statement('CREATE INDEX listings_search_vector_idx ON listings USING GIN (search_vector)');
        DB::statement('CREATE INDEX users_preferences_idx ON users USING GIN (preferences)');
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('moderation_logs');
        Schema::dropIfExists('reports');
        Schema::dropIfExists('favorites');
        Schema::dropIfExists('messages');
        Schema::dropIfExists('conversations');
        Schema::dropIfExists('listing_photos');
        Schema::dropIfExists('listings');

        // Drop ENUM types
        DB::statement("DROP TYPE IF EXISTS report_status");
        DB::statement("DROP TYPE IF EXISTS listing_status");
        DB::statement("DROP TYPE IF EXISTS listing_type");
    }
};
