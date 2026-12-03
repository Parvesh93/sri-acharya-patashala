<?php
namespace App\Http\Controllers;
use Illuminate\Http\Request;
class LocaleController extends Controller {
 public function update(Request $request) {
  $data=$request->validate(['locale'=>'required|in:en,kn,hi']);
  $request->session()->put('site_locale',$data['locale']);
  $previous=url()->previous();
  $base=rtrim($request->getSchemeAndHttpHost(),'/');
  return redirect(str_starts_with($previous,$base.'/')?$previous:route('home'));
 }
}
