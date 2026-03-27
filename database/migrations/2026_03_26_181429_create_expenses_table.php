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
    Schema::create('expenses', function (Blueprint $table) {
        $table->id();
        // هذا السطر يربط المصروف بالمستخدم (صاحب الحساب)
        $table->foreignId('user_id')->constrained()->onDelete('cascade');
        
        $table->string('title');        // اسم الصرفية (مثلاً: غداء)
        $table->decimal('amount', 10, 2); // المبلغ (مثلاً: 150.50)
        $table->string('category');     // التصنيف (أكل، سكن، مواصلات)
        $table->date('entry_date');      // تاريخ الصرف
        $table->timestamps();           // تاريخ الإنشاء والتعديل (تلقائي)
    });
}

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('expenses');
    }
};
