<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\Category;
use App\Models\Article;
use App\Models\StarterKit;
use Illuminate\Http\Request;

class StoreController extends Controller
{
    public function home()
    {
        $products = Product::visible()->with(['category','store'])
            ->latest()
            ->take(8)
            ->get();

        $categories = Category::active()->withCount(['products'=>fn($q)=>$q->visible()])->get();

        return view('pages.home', compact('products', 'categories'));
    }

    public function shop(Request $r)
    {
        $filters = $r->validate(['q'=>'nullable|string|max:120','category'=>'nullable|integer|min:1','sort'=>'nullable|in:price_asc,price_desc','available'=>'nullable|boolean']);
        $q = Product::visible()->with(['category','store'])
            ->when(!empty($filters['q']),fn($x)=>$x->where(function($match)use($filters){$match->where('name','like','%'.$filters['q'].'%')->orWhereHas('store',fn($s)=>$s->where('store_name','like','%'.$filters['q'].'%'));}))
            ->when(!empty($filters['category']),fn($x)=>$x->where('category_id',$filters['category']))
            ->when($r->boolean('available'),fn($x)=>$x->where('stock','>',0)->whereNotNull('store_id'))
            ->when(($filters['sort']??null)==='price_asc',fn($x)=>$x->orderBy('price'))
            ->when(($filters['sort']??null)==='price_desc',fn($x)=>$x->orderByDesc('price'))
            ->when(empty($filters['sort']),fn($x)=>$x->latest())->orderByDesc('id');

        $products = $q->paginate(12)->withQueryString();

        $categories = Category::active()->get();

        return view('pages.shop', compact('products', 'categories'));
    }

    public function starterKits(Request $request)
    {
        $category = $request->query('category');

        $kits = StarterKit::where('is_active', 1)->where(fn($q)=>$q->whereNull('store_id')->orWhereHas('store',fn($s)=>$s->where('status','approved')->where('operational_status','active')->whereHas('user',fn($u)=>$u->where('account_status','active'))))
            ->when($category, fn($q) => $q->where('category', $category))
            ->with('items.product')->latest()
            ->get()->filter(fn($kit)=>!$kit->store_id || ($kit->items->isNotEmpty() && $kit->items->every(fn($i)=>$i->product && $i->product->is_active && (int)$i->product->store_id===(int)$kit->store_id)))->each(function($kit){ if($kit->store_id) $kit->price=$kit->items->sum(fn($i)=>(float)$i->product->price*$i->quantity); });

        $groups = [
            'vegetable' => 'Vegetable Kits',
            'flower' => 'Flower Kits',
            'balcony' => 'Balcony Kits',
            'beginner' => 'Beginner Kits',
        ];

        return view('pages.starter-kits', compact('kits', 'groups', 'category'));
    }

    public function starterKitDetail(StarterKit $starterKit)
    {
        abort_unless($starterKit->is_active && (!$starterKit->store_id || $starterKit->store?->isOperational()),404);
        $starterKit->load('items.product.category');
        if($starterKit->store_id){ abort_unless($starterKit->items->isNotEmpty() && $starterKit->items->every(fn($i)=>$i->product && $i->product->is_active && (int)$i->product->store_id===(int)$starterKit->store_id),404); $starterKit->price=$starterKit->items->sum(fn($i)=>(float)$i->product->price*$i->quantity); }
        return view('pages.starter-kit-detail',compact('starterKit'));
    }

    public function product(Product $product)
    {
        abort_unless(Product::visible()->whereKey($product->id)->exists(), 404);

        $product->load(['category','store.user']);
        return view('pages.product', compact('product'));
    }

    public function page(string $slug)
    {
        $map = [
            'orders' => 'Riwayat Pesanan',
            'profile' => 'Profil Saya',
        ];

        abort_unless(isset($map[$slug]), 404);

        return view('pages.feature', [
            'title' => $map[$slug],
            'slug' => $slug,
        ]);
    }

    public function articles()
    {
        $articles = Article::where('is_published', 1)->where(fn($q)=>$q->whereNull('store_id')->orWhere('moderation_status','approved'))
            ->latest('published_at')
            ->paginate(9);

        return view('pages.articles', compact('articles'));
    }

    public function article(Article $article)
    {
        abort_unless($article->is_published && (!$article->store_id || $article->moderation_status==='approved'), 404);

        return view('pages.article', compact('article'));
    }

    public function whatsapp()
    {
        $n = preg_replace('/\D/', '', '6281291772006');

        return redirect(
            'https://wa.me/' . $n . '?text=' . urlencode(
                'Halo Growmate, saya ingin bertanya tentang produk dan kebutuhan berkebun.'
            )
        );
    }
}
