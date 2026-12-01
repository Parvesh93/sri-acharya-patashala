<?php
namespace Database\Seeders;
use Illuminate\Database\Seeder;
use App\Models\Course;
class PatashalaCourseSeeder extends Seeder {
 public function run():void {
    $items=[
      ['Vedic Education','Krishna Yajur Veda and traditional Vedic study.'],
      ['Agama Shastra','Pancharatra Agama and practical temple traditions.'],
      ['Divya Prabandham','The sacred hymns of the Alwars.'],
      ['Sanskrit','Language, scripture and traditional learning.'],
      ['General Education','Foundational academic education including NIOS pathways.'],
      ['Computer Education','Digital literacy and essential computer skills.'],
      ['Life Skills','Cooking, gardening, yoga and everyday practical learning.'],
    ];
    foreach($items as $i=>$item) Course::updateOrCreate(['slug'=>\Illuminate\Support\Str::slug($item[0])],['title'=>$item[0],'summary'=>$item[1],'sort_order'=>$i,'is_active'=>true]);
 }
}
