<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('users', function (Blueprint $table) {
            $table->id();
            $table->string('username', 50)->unique();
            $table->string('email', 100)->unique();
            $table->string('password');
            $table->string('phone', 20)->nullable();
            $table->text('bio')->nullable();
            $table->string('avatar')->default('default-avatar.jpg');
            $table->date('seller_since')->useCurrent();
            $table->decimal('rating', 2, 1)->default(0);
            $table->unsignedInteger('reviews_count')->default(0);

            $table->boolean('email_notifications')->default(true);
            $table->boolean('chat_notifications')->default(true);
            $table->boolean('push_notifications')->default(true);

            // BUG FIX: login.php / verify-email.php read and write
            // email_verified, verification_code and verification_expires,
            // but the shipped thriftshop_db.sql `users` table never
            // defined them — registration/verification would fail with an
            // "Unknown column" SQL error against the real schema. Added
            // here so the code and schema finally agree.
            $table->boolean('email_verified')->default(false);
            $table->string('verification_code', 6)->nullable();
            $table->timestamp('verification_expires')->nullable();

            $table->rememberToken();

            $table->unsignedInteger('login_attempts')->default(0);
            $table->dateTime('locked_until')->nullable();
            $table->dateTime('last_login')->nullable();
            $table->boolean('is_admin')->default(false);

            $table->timestamps();

            $table->index('is_admin');
            $table->index('created_at');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('users');
    }
};
