<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;
return new class extends Migration {
 public function up(): void {
  // Preserve messages if the old non-unique conversation index allowed duplicate rooms.
  DB::transaction(function(){
   $duplicates=DB::table('conversations')->select('customer_id','store_id')->groupBy('customer_id','store_id')->havingRaw('COUNT(*) > 1')->get();
   foreach($duplicates as $pair){
    $rooms=DB::table('conversations')->where('customer_id',$pair->customer_id)->where('store_id',$pair->store_id)->orderBy('id')->get();
    $keep=$rooms->first(); $ids=$rooms->pluck('id')->slice(1)->values()->all();
    DB::table('messages')->whereIn('conversation_id',$ids)->update(['conversation_id'=>$keep->id]);
    DB::table('conversations')->where('id',$keep->id)->update(['last_message_at'=>DB::table('messages')->where('conversation_id',$keep->id)->max('created_at')]);
    DB::table('conversations')->whereIn('id',$ids)->delete();
   }
  });
  if(!Schema::hasIndex('conversations','gm_chat_pair_unique')) Schema::table('conversations',fn(Blueprint $t)=>$t->unique(['customer_id','store_id'],'gm_chat_pair_unique'));
  foreach(['customer_archived_at','seller_archived_at'] as $col) if(!Schema::hasColumn('conversations',$col)) Schema::table('conversations',fn(Blueprint $t)=>$t->timestamp($col)->nullable());
  if(!Schema::hasColumn('messages','reference_data')) Schema::table('messages',fn(Blueprint $t)=>$t->json('reference_data')->nullable());
  if(!Schema::hasColumn('messages','attachment_path')) Schema::table('messages',fn(Blueprint $t)=>$t->string('attachment_path')->nullable());
  if(!Schema::hasColumn('messages','reply_to_id')) Schema::table('messages',fn(Blueprint $t)=>$t->foreignId('reply_to_id')->nullable()->constrained('messages')->nullOnDelete());
  if(!Schema::hasTable('chat_reports')) Schema::create('chat_reports',function(Blueprint $t){$t->id();$t->foreignId('conversation_id')->constrained()->cascadeOnDelete();$t->foreignId('reporter_id')->constrained('users')->cascadeOnDelete();$t->foreignId('message_id')->constrained()->cascadeOnDelete();$t->text('reason');$t->string('status')->default('pending');$t->timestamps();});
 }
 public function down(): void {
  Schema::dropIfExists('chat_reports');
  Schema::table('messages',function(Blueprint $t){$t->dropConstrainedForeignId('reply_to_id');$t->dropColumn(['reference_data','attachment_path']);});
  Schema::table('conversations',function(Blueprint $t){$t->dropUnique('gm_chat_pair_unique');$t->dropColumn(['customer_archived_at','seller_archived_at']);});
 }
};
