<?php
namespace App\Http\Middleware;
use Closure;
use Illuminate\Http\Request;
class SetSiteLocale {
 public function handle(Request $request, Closure $next) {
  $locale=$request->session()->get('site_locale','en');
  if(!in_array($locale,['en','kn','hi'],true)||$request->is('admin','admin/*','student','student/*'))$locale='en';
  app()->setLocale($locale);
  return $next($request);
 }
}
