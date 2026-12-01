<?php
namespace App\Console\Commands;
use App\Models\User;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Hash;
class CreatePatashalaUser extends Command {
 protected $signature='patashala:create-user {email} {--role=student}';
 protected $description='Create an admin or student with an interactively supplied password';
 public function handle(): int {
   $role=$this->option('role');
   if(!in_array($role,['admin','student'],true)) {$this->error('Role must be admin or student');return self::FAILURE;}
   $email=$this->argument('email');
   if(!filter_var($email,FILTER_VALIDATE_EMAIL)){$this->error('Invalid email.');return self::FAILURE;}
   $name=$this->ask('Name'); $password=$this->secret('Password (minimum 12 characters)');
   if(strlen((string)$password)<12){$this->error('Password too short.');return self::FAILURE;}
   if(User::where('email',$email)->exists()){$this->error('Email already exists.');return self::FAILURE;}
   User::create(['name'=>$name,'email'=>$email,'role'=>$role,'password'=>Hash::make($password)]);
   $this->info('Account created.');return self::SUCCESS;
 }
}
