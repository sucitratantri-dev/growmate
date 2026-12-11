<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
return new class extends Migration {
 public function up():void {if(!Schema::hasColumn('stores','chat_preferences')) Schema::table('stores',fn(Blueprint $t)=>$t->json('chat_preferences')->nullable());if(!Schema::hasColumn('messages','automatic_kind')) Schema::table('messages',fn(Blueprint $t)=>$t->string('automatic_kind',20)->nullable());}
 public function down():void {Schema::table('messages',fn(Blueprint $t)=>$t->dropColumn('automatic_kind'));Schema::table('stores',fn(Blueprint $t)=>$t->dropColumn('chat_preferences'));}
};
