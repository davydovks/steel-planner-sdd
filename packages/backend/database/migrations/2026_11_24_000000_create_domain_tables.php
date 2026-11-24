<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('customer_types', function (Blueprint $table): void {
            $table->id();
            $table->string('name');
            $table->timestamps();
        });

        Schema::create('customers', function (Blueprint $table): void {
            $table->id();
            $table->unsignedBigInteger('type_id')->index();
            $table->string('name');
            $table->string('address');
            $table->string('TIN')->index();
            $table->timestamps();
        });

        Schema::create('orders', function (Blueprint $table): void {
            $table->id();
            $table->unsignedBigInteger('customer_id')->index();
            $table->string('name');
            $table->timestamp('due_date');
            $table->timestamps();
        });

        Schema::create('structures', function (Blueprint $table): void {
            $table->id();
            $table->unsignedBigInteger('order_id')->index();
            $table->string('name');
            $table->float('quantity');
            $table->timestamps();
        });

        Schema::create('parts', function (Blueprint $table): void {
            $table->id();
            $table->unsignedBigInteger('order_id')->index();
            $table->string('position');
            $table->float('weight');
            $table->string('profile');
            $table->timestamps();
        });

        Schema::create('part_quantities', function (Blueprint $table): void {
            $table->id();
            $table->unsignedBigInteger('structure_id')->index();
            $table->unsignedBigInteger('part_id')->index();
            $table->float('quantity');
            $table->string('position');
            $table->timestamps();
        });

        Schema::create('roles', function (Blueprint $table): void {
            $table->id();
            $table->string('name');
            $table->timestamps();
        });

        Schema::create('stages', function (Blueprint $table): void {
            $table->id();
            $table->string('name');
            $table->timestamps();
        });

        Schema::create('operators', function (Blueprint $table): void {
            $table->id();
            $table->string('first_name');
            $table->string('last_name');
            $table->boolean('is_active')->default(true);
            $table->string('external_id')->index();
            $table->timestamps();
        });

        Schema::create('qualifications', function (Blueprint $table): void {
            $table->id();
            $table->unsignedBigInteger('stage_id')->index();
            $table->unsignedBigInteger('operator_id')->index();
            $table->timestamps();
        });

        Schema::create('production_records', function (Blueprint $table): void {
            $table->id();
            $table->unsignedBigInteger('structure_id')->index();
            $table->unsignedBigInteger('stage_id')->index();
            $table->unsignedBigInteger('operator_id')->index();
            $table->float('quantity');
            $table->timestamp('timestamp');
            $table->unsignedBigInteger('reported_by')->index();
            $table->timestamps();
        });

        Schema::create('fabrication_records', function (Blueprint $table): void {
            $table->id();
            $table->unsignedBigInteger('part_id')->index();
            $table->unsignedBigInteger('operator_id')->index();
            $table->integer('quantity');
            $table->timestamp('timestamp');
            $table->unsignedBigInteger('reported_by')->index();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('fabrication_records');
        Schema::dropIfExists('production_records');
        Schema::dropIfExists('qualifications');
        Schema::dropIfExists('operators');
        Schema::dropIfExists('stages');
        Schema::dropIfExists('roles');
        Schema::dropIfExists('part_quantities');
        Schema::dropIfExists('parts');
        Schema::dropIfExists('structures');
        Schema::dropIfExists('orders');
        Schema::dropIfExists('customers');
        Schema::dropIfExists('customer_types');
    }
};
