<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('categories', function (Blueprint $table) {
            $table->id();
            $table->string('name', 80)->unique();
            $table->string('description', 240)->nullable();
            $table->timestamps();
        });

        foreach (['lost_reports', 'found_items'] as $name) {
            Schema::create($name, function (Blueprint $table) use ($name) {
                $table->id();
                $table->foreignId('user_id')->constrained()->restrictOnDelete();
                $table->foreignId('category_id')->constrained()->restrictOnDelete();
                $table->string('item_name', 100)->index();
                $table->text('description');
                $table->string('photo')->nullable();
                if ($name === 'lost_reports') {
                    $table->string('last_seen_location', 150);
                    $table->date('lost_date')->index();
                    $table->enum('status', ['Hilang', 'Dikembalikan'])->default('Hilang');
                    $table->boolean('share_contact')->default(false);
                } else {
                    $table->string('found_location', 150);
                    $table->date('found_date')->index();
                    $table->string('storage_location', 150);
                    $table->enum('status', ['Ditemukan', 'Dikembalikan'])->default('Ditemukan');
                }
                $table->time('event_time')->nullable();
                $table->timestamps();
            });
        }

        Schema::create('claims', function (Blueprint $table) {
            $table->id();
            $table->foreignId('found_item_id')->constrained()->restrictOnDelete();
            $table->foreignId('user_id')->constrained()->restrictOnDelete();
            $table->text('proof_description')->nullable();
            $table->string('proof_photo')->nullable();
            $table->enum('status', ['Menunggu', 'Disetujui', 'Ditolak'])->default('Menunggu')->index();
            $table->text('admin_note')->nullable();
            $table->foreignId('reviewer_id')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamp('reviewed_at')->nullable();
            $table->timestamps();
        });

        Schema::create('activities', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->nullable()->constrained()->nullOnDelete();
            $table->foreignId('actor_id')->nullable()->constrained('users')->nullOnDelete();
            $table->string('message', 350);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        foreach (['activities', 'claims', 'found_items', 'lost_reports', 'categories'] as $table) {
            Schema::dropIfExists($table);
        }
    }
};
