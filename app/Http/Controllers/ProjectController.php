<?php
namespace App\Http\Controllers;
use App\Models\{Project,ProjectImage};
use Illuminate\Http\Request;
use Illuminate\Support\Facades\{DB,Storage};
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;
class ProjectController extends Controller {
 public function publicIndex(Request $r){
  $data=$r->validate(['category'=>'nullable|in:project,activity']);
  $query=Project::published()->with('cover');
  if(!empty($data['category']))$query->where('category',$data['category']);
  return view('site.projects',['projects'=>$query->orderByDesc('published_at')->paginate(9)->withQueryString()]);
 }
 public function show(Project $project){
  abort_unless($project->isPublished(),404);
  $project->load(['images','cover']);
  return view('site.project',compact('project'));
 }
 private function serve(Project $project,ProjectImage $image){
  abort_unless((int)$image->project_id===(int)$project->id,404);
  $disk=Storage::disk('local');abort_unless($disk->exists($image->path),404);
  $mime=$disk->mimeType($image->path);
  abort_unless(in_array($mime,['image/jpeg','image/png','image/webp'],true),404);
  return $disk->response($image->path,null,['Content-Type'=>$mime,'Cache-Control'=>'private, no-store','X-Content-Type-Options'=>'nosniff'],'inline');
 }
 public function image(Project $project,ProjectImage $image){abort_unless($project->isPublished(),404);return $this->serve($project,$image);}
 public function adminImage(Project $project,ProjectImage $image){return $this->serve($project,$image);}
 public function index(Request $r){
  $data=$r->validate(['q'=>'nullable|string|max:100','status'=>'nullable|in:draft,published,archived']);
  $query=Project::withCount('images');
  if(!empty($data['q']))$query->where('title','like','%'.$data['q'].'%');
  if(!empty($data['status']))$query->where('status',$data['status']);
  return view('admin.projects.index',['projects'=>$query->latest()->paginate(20)->withQueryString()]);
 }
 public function create(){return view('admin.projects.edit',['project'=>new Project(['category'=>'project','status'=>'draft','featured'=>false])]);}
 private function fields(Request $r,?Project $project=null):array{
  $data=$r->validate(['title'=>'required|string|max:160','category'=>'required|in:project,activity','summary'=>'required|string|max:500','description'=>'required|string|max:30000','location'=>'nullable|string|max:160','event_date'=>'nullable|date_format:Y-m-d','status'=>'required|in:draft,published,archived','featured'=>'required|boolean','publish_confirmed'=>'nullable|accepted']);
  if($data['status']==='published' && !$r->boolean('publish_confirmed'))throw ValidationException::withMessages(['publish_confirmed'=>'Confirm content accuracy and permission for public images before publishing.']);
  unset($data['publish_confirmed']);
  $data['published_at']=$data['status']==='published'?($project?->published_at??now()):null;
  return $data;
 }
 public function store(Request $r){
  $data=$this->fields($r);$data['slug']=(Str::slug($data['title'])?:'initiative').'-'.Str::lower(Str::random(8));
  $project=Project::create($data);return redirect()->route('admin.projects.edit',$project)->with('success','Project created. You can now add images.');
 }
 public function edit(Project $project){$project->load('images');return view('admin.projects.edit',compact('project'));}
 public function update(Request $r,Project $project){$project->update($this->fields($r,$project));return back()->with('success','Project updated.');}
 public function upload(Request $r,Project $project){
  $r->validate(['images'=>'required|array|max:8','images.*'=>'required|image|mimes:jpg,jpeg,png,webp|max:4096|dimensions:max_width=6000,max_height=6000','permission'=>'accepted']);
  $stored=[];
  try{
   DB::transaction(function()use($r,$project,&$stored){
    $row=Project::lockForUpdate()->findOrFail($project->id);
    if($row->images()->count()+count($r->file('images'))>30)throw ValidationException::withMessages(['images'=>'Maximum 30 images per project.']);
    $order=(int)$row->images()->max('sort_order');
    $hasCover=$row->images()->where('is_cover',true)->exists();
    foreach($r->file('images') as $file){
     $path=$file->store('project-images','local');if(!$path)throw new \RuntimeException('Image storage failed.');
     $stored[]=$path;$row->images()->create(['path'=>$path,'sort_order'=>++$order,'is_cover'=>!$hasCover]);$hasCover=true;
    }
   });
  }catch(\Throwable $e){Storage::disk('local')->delete($stored);throw $e;}
  return back()->with('success','Gallery images uploaded.');
 }
 public function updateImage(Request $r,Project $project,ProjectImage $image){
  abort_unless((int)$image->project_id===(int)$project->id,404);
  $data=$r->validate(['alt_text'=>'nullable|string|max:200','sort_order'=>'required|integer|min:0|max:9999','is_cover'=>'nullable|boolean']);
  DB::transaction(function()use($project,$image,$data){
   Project::lockForUpdate()->findOrFail($project->id);
   if(!empty($data['is_cover'])){$project->images()->reorder()->update(['is_cover'=>false]);$data['is_cover']=true;}
   else unset($data['is_cover']);
   $image->update($data);
  });return back()->with('success','Image updated.');
 }
 public function deleteImage(Project $project,ProjectImage $image){
  abort_unless((int)$image->project_id===(int)$project->id,404);
  DB::transaction(function()use($project,$image){
   Project::lockForUpdate()->findOrFail($project->id);$image->delete();
   if($image->is_cover)$project->images()->first()?->update(['is_cover'=>true]);
  });Storage::disk('local')->delete($image->path);return back()->with('success','Image removed.');
 }
}
