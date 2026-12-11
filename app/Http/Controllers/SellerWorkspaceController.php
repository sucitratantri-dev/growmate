<?php
namespace App\Http\Controllers;

use App\Models\{Article, Product, StarterKit, Store, SellerOrder, OrderItem, PlatformCommission};
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;

class SellerWorkspaceController extends Controller
{
    private function store(bool $write = false): Store
    {
        $user = auth()->user();
        abort_unless($user && $user->role === 'seller' && $user->account_status === 'active', 403);
        $store = $user->store;
        abort_unless($store && $store->status === 'approved', 403);
        abort_if($write && !$store->isOperational(), 403, 'Toko nonaktif. Hubungi Admin.');
        return $store;
    }
    private function owned($model, Store $store): void
    {
        abort_unless((int)$model->store_id === (int)$store->id, 404);
    }
    private function touchStore(Store $store): void { $store->update(['last_activity_at'=>now()]); }
    public function kits()
    {
        $store=$this->store();
        $kits=StarterKit::where('store_id',$store->id)->withCount('items')->latest()->paginate(12);
        return view('seller.kits.index',compact('store','kits'));
    }
    public function kitForm(?StarterKit $kit=null)
    {
        $store=$this->store(true);
        $kit=$kit ?? new StarterKit;
        if ($kit->exists) { $this->owned($kit,$store); $kit->load('items'); }
        $products=$store->products()->where('is_active',true)->orderBy('name')->get();
        return view('seller.kits.form',compact('kit','products'));
    }
    public function saveKit(Request $request, ?StarterKit $kit=null)
    {
        $store=$this->store(true); $kit=$kit ?? new StarterKit;
        if ($kit->exists) $this->owned($kit,$store);
        $data=$request->validate(['name'=>'required|string|max:160','description'=>'nullable|string|max:5000','category'=>'required|in:vegetable,flower,balcony,beginner','image'=>'nullable|image|mimes:jpg,jpeg,png,webp|max:4096','items'=>'required|array|max:100','items.*'=>'nullable|integer|min:0|max:99']);
        $chosen=collect($data['items'])->filter(fn($qty)=>(int)$qty>0);
        if ($chosen->isEmpty()) throw ValidationException::withMessages(['items'=>'Pilih minimal satu produk.']);
        $products=$store->products()->where('is_active',true)->whereIn('id',$chosen->keys())->get()->keyBy('id');
        if ($products->count()!==$chosen->count()) throw ValidationException::withMessages(['items'=>'Produk harus aktif dan milik tokomu.']);
        $price=$chosen->map(fn($qty,$id)=>(float)$products[$id]->price*(int)$qty)->sum();
        if ($price>9999999999.99) throw ValidationException::withMessages(['items'=>'Nilai paket terlalu besar.']);
        $fields=['store_id'=>$store->id,'name'=>$data['name'],'description'=>$data['description']??null,'category'=>$data['category'],'price'=>$price,'is_active'=>$request->boolean('is_active')];
        if (!$kit->exists) $fields['slug']=Str::slug($data['name']).'-'.Str::lower(Str::random(12));
        if ($request->hasFile('image')) { $path=$request->file('image')->store('kits','public'); abort_unless($path,500,'Foto gagal disimpan.'); $fields['image']=$path; }
        DB::transaction(function() use($kit,$fields,$chosen,$store){
            $kit->fill($fields)->save(); $kit->items()->delete();
            foreach($chosen as $id=>$qty) $kit->items()->create(['product_id'=>$id,'quantity'=>$qty]);
            $this->touchStore($store);
        });
        return redirect()->route('seller.starter-kits.index')->with('success','Paket berhasil disimpan.');
    }
    public function deleteKit(StarterKit $kit)
    {
        $store=$this->store(true); $this->owned($kit,$store); $kit->delete(); $this->touchStore($store);
        return back()->with('success','Paket dihapus.');
    }
    public function addKit(StarterKit $kit)
    {
        abort_unless($kit->is_active && $kit->store?->isOperational(),404);
        abort_if(auth()->check() && (int)auth()->id()===(int)$kit->store->user_id,403);
        $kit->load('items.product'); $cart=session('cart',[]);
        $quantities=$kit->items->groupBy('product_id')->map(fn($items)=>$items->sum('quantity'));
        if ($quantities->isEmpty()) return back()->with('error','Paket kosong.');
        foreach($quantities as $id=>$qty){
            $p=$kit->items->firstWhere('product_id',$id)->product;
            $n=(int)($cart[$id]['quantity']??0)+$qty;
            if (!$p || !$p->is_active || (int)$p->store_id!==(int)$kit->store_id || $n>$p->stock || $n>99) return back()->with('error','Isi paket atau stok tidak tersedia.');
            $cart[$id]=['product_id'=>$id,'name'=>$p->name,'price'=>(float)$p->price,'quantity'=>$n,'image'=>$p->image,'stock'=>$p->stock,'store_id'=>$p->store_id,'store_name'=>$kit->store->store_name,'available'=>true,'selected'=>true];
        }
        session(['cart'=>$cart]); session()->forget('buy_now');
        return redirect()->route('cart')->with('success','Isi paket ditambahkan ke keranjang dengan harga produk saat ini.');
    }
    public function articles()
    {
        $store=$this->store(); $articles=Article::where('store_id',$store->id)->latest()->paginate(12);
        return view('seller.journal.index',compact('store','articles'));
    }
    public function articleForm(?Article $article=null)
    {
        $store=$this->store(true); $article=$article??new Article;
        if($article->exists) $this->owned($article,$store);
        return view('seller.journal.form',compact('article'));
    }
    public function saveArticle(Request $request, ?Article $article=null)
    {
        $store=$this->store(true); $article=$article??new Article;
        if($article->exists) $this->owned($article,$store);
        $data=$request->validate(['title'=>'required|string|max:180','excerpt'=>'nullable|string|max:500','body'=>'required|string|max:50000','image'=>'nullable|image|mimes:jpg,jpeg,png,webp|max:4096','action'=>'required|in:draft,submit']);
        $fields=['store_id'=>$store->id,'title'=>$data['title'],'excerpt'=>$data['excerpt']??null,'body'=>$data['body'],'is_published'=>false,'published_at'=>null,'moderation_status'=>$data['action']==='submit'?'pending':'draft','moderation_note'=>null];
        if(!$article->exists) $fields['slug']=Str::slug($data['title']).'-'.Str::lower(Str::random(12));
        if($request->hasFile('image')) { $path=$request->file('image')->store('journal','public'); abort_unless($path,500,'Foto gagal disimpan.'); $fields['image']=$path; }
        $article->fill($fields)->save(); $this->touchStore($store);
        return redirect()->route('seller.articles.index')->with('success','Artikel disimpan. Artikel yang diajukan menunggu moderasi Admin.');
    }
    public function deleteArticle(Article $article)
    {
        $store=$this->store(true); $this->owned($article,$store); $article->delete(); $this->touchStore($store); return back()->with('success','Artikel dihapus.');
    }
    public function moderate(Request $request, Article $article)
    {
        abort_unless(auth()->user()?->role==='admin' && $article->store_id,403);
        $data=$request->validate(['decision'=>'required|in:approved,rejected','note'=>'nullable|required_if:decision,rejected|string|max:1000']);
        DB::transaction(function() use($article,$data){
            $locked=Article::whereKey($article->id)->lockForUpdate()->firstOrFail();
            abort_unless($locked->moderation_status==='pending',409);
            $approved=$data['decision']==='approved';
            $locked->update(['moderation_status'=>$data['decision'],'moderation_note'=>$data['note']??null,'is_published'=>$approved,'published_at'=>$approved?now():null]);
            \App\Models\AdminActivityLog::record('journal_'.$data['decision'],auth()->id(),$locked->store_id,$data['note']??null,['article_id'=>$locked->id]);
        });
        return back()->with('success','Keputusan moderasi disimpan.');
    }
    public function storeInfo() { return view('seller.store', ['store'=>$this->store()]); }
    public function updateStore(Request $request)
    {
        $store=$this->store(true); $data=$request->validate(['store_name'=>['required','string','max:160',\Illuminate\Validation\Rule::unique('stores','store_name')->ignore($store->id)],'description'=>'nullable|string|max:5000','phone'=>'required|string|max:30','address'=>'required|string|max:1000','logo'=>'nullable|image|mimes:jpg,jpeg,png,webp|max:4096','banner'=>'nullable|image|mimes:jpg,jpeg,png,webp|max:4096']);
        foreach(['logo','banner'] as $field){ unset($data[$field]); if($request->hasFile($field)) { $path=$request->file($field)->store('stores','public'); abort_unless($path,500,'Foto gagal disimpan.'); $data[$field]=$path; } }
        $store->update($data+['last_activity_at'=>now()]); return back()->with('success','Informasi toko diperbarui.');
    }
    public function requestReactivation()
    {
        $store=$this->store(); abort_unless($store->operational_status==='inactive',422);
        DB::transaction(function()use($store){$s=Store::whereKey($store->id)->lockForUpdate()->firstOrFail();abort_unless($s->operational_status==='inactive',409);if(!$s->reactivation_requested_at){$s->update(['reactivation_requested_at'=>now()]);\App\Models\AdminActivityLog::record('reactivation_requested',auth()->id(),$s->id);}}); return back()->with('success','Permintaan aktivasi ulang tercatat.');
    }
    public function publicStore(Store $store)
    {
        abort_unless($store->isOperational(),404);
        $products=$store->products()->where('is_active',true)->latest()->paginate(12);
        return view('pages.seller-store',compact('store','products'));
    }
    public function statistics(Request $request)
    {
        $store=$this->store(); $data=$request->validate(['from'=>'nullable|date_format:Y-m-d','to'=>'nullable|date_format:Y-m-d']);
        $from=$data['from']??now()->startOfMonth()->toDateString(); $to=$data['to']??now()->toDateString();
        if($from>$to) throw ValidationException::withMessages(['to'=>'Tanggal akhir harus setelah tanggal mulai.']);
        $orders=SellerOrder::where('store_id',$store->id)->where('status','completed')->whereHas('order',fn($q)=>$q->where('payment_status','paid'))->whereDate('completed_at','>=',$from)->whereDate('completed_at','<=',$to);
        $items=OrderItem::whereIn('seller_order_id',(clone $orders)->select('id'));
        $commissions=PlatformCommission::where('store_id',$store->id)->whereDate('recognized_at','>=',$from)->whereDate('recognized_at','<=',$to)->where('status','earned');
        $stats=['sales'=>(clone $items)->sum('subtotal'),'sold'=>(clone $items)->sum('quantity'),'orders'=>(clone $orders)->count(),'fee'=>(clone $commissions)->sum('commission_amount'),'net'=>(clone $commissions)->sum('seller_net_amount')];
        $top=(clone $items)->selectRaw('product_name,SUM(quantity) as qty,SUM(subtotal) as sales')->groupBy('product_name')->orderByDesc('qty')->limit(10)->get();
        $daily=(clone $orders)->selectRaw('DATE(completed_at) as day, SUM(subtotal) as sales')->groupByRaw('DATE(completed_at)')->orderBy('day')->get();
        return view('seller.statistics',compact('stats','top','daily','from','to'));
    }
}
