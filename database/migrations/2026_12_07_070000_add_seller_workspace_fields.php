<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
return new class extends Migration {
    public function up(): void {
        if(!Schema::hasColumn('starter_kits','store_id')) Schema::table('starter_kits',fn(Blueprint $t)=>$t->foreignId('store_id')->nullable()->constrained('stores')->restrictOnDelete());
        if(!Schema::hasColumn('articles','store_id')) Schema::table('articles',fn(Blueprint $t)=>$t->foreignId('store_id')->nullable()->constrained('stores')->restrictOnDelete());
        if(!Schema::hasColumn('articles','moderation_status')) Schema::table('articles',fn(Blueprint $t)=>$t->string('moderation_status')->default('draft'));
        if(!Schema::hasColumn('articles','moderation_note')) Schema::table('articles',fn(Blueprint $t)=>$t->text('moderation_note')->nullable());
        if(!Schema::hasColumn('stores','logo')) Schema::table('stores',fn(Blueprint $t)=>$t->string('logo')->nullable());
        if(!Schema::hasColumn('stores','banner')) Schema::table('stores',fn(Blueprint $t)=>$t->string('banner')->nullable());
    }
    public function down(): void {
        Schema::table('starter_kits', fn(Blueprint $t) => $t->dropConstrainedForeignId('store_id'));
        Schema::table('articles', function(Blueprint $t) { $t->dropConstrainedForeignId('store_id'); $t->dropColumn(['moderation_status','moderation_note']); });
        Schema::table('stores', fn(Blueprint $t) => $t->dropColumn(['logo','banner']));
    }
};
