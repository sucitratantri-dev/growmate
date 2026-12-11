<?php
namespace App\Http\Controllers;
use App\Models\{Category,AdminActivityLog};
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
class AdminCategoryController extends Controller {
 private function admin(){abort_unless(auth()->user()?->role==='admin',403);}
 public function index(Request $r){$this->admin();$d=$r->validate(['q'=>'nullable|string|max:100']);$categories=Category::withCount('products')->when(!empty($d['q']),fn($q)=>$q->where('name','like','%'.$d['q'].'%'))->orderBy('sort_order')->orderBy('name')->paginate(20)->withQueryString();return view('admin.categories',compact('categories'));}
 public function store(Request $r){return $this->save($r);}
 public function update(Request $r,Category $category){return $this->save($r,$category);}
 private function save(Request $r,?Category $category=null){$this->admin();$d=$r->validate(['name'=>['required','string','max:160',Rule::unique('categories','name')->ignore($category?->id)],'description'=>'nullable|string|max:1000','sort_order'=>'required|integer|min:0|max:99999','is_active'=>'required|boolean','image'=>'nullable|image|mimes:jpeg,jpg,png,webp|max:4096']);unset($d['image']);if($r->hasFile('image')){$d['image']=$r->file('image')->store('categories','public');abort_unless($d['image'],500);}$c=DB::transaction(function()use($category,$d){$c=$category?Category::whereKey($category->id)->lockForUpdate()->firstOrFail():new Category;if(!$c->exists)$c->slug=(Str::slug($d['name'])?:'kategori').'-'.Str::lower(Str::random(8));$c->fill($d)->save();AdminActivityLog::record('category_saved',auth()->id(),null,'Kategori diperbarui.',['category_id'=>$c->id]);return $c;});return back()->with('success','Kategori disimpan.');}
 public function delete(Category $category){$this->admin();DB::transaction(function()use($category){$c=Category::whereKey($category->id)->lockForUpdate()->firstOrFail();abort_if($c->products()->exists(),409,'Kategori digunakan produk. Nonaktifkan saja.');$id=$c->id;$c->delete();AdminActivityLog::record('category_deleted',auth()->id(),null,'Kategori kosong dihapus.',['category_id'=>$id]);});return back()->with('success','Kategori kosong dihapus.');}
}
