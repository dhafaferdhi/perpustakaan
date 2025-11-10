<?php

namespace App\Console\Commands;

use App\Models\User;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;

class CreateAdminUser extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'admin:create {--email=} {--name=} {--password=} {--token=}';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Create an admin user with email verification or token';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $this->info('=== ITENAS Admin User Creation ===');
        
        // Check if using token method
        if ($token = $this->option('token')) {
            return $this->createWithToken($token);
        }
        
        // Interactive mode
        return $this->createInteractive();
    }
    
    private function createWithToken($token)
    {
        // Validate token (you can customize this)
        $validTokens = ['ITENAS_ADMIN_2024', 'SUPER_ADMIN_2024'];
        
        if (!in_array($token, $validTokens)) {
            $this->error('Invalid admin token!');
            return 1;
        }
        
        $this->info('Token validated successfully!');
        
        $email = $this->option('email') ?: $this->ask('Enter admin email');
        $name = $this->option('name') ?: $this->ask('Enter admin name');
        $password = $this->option('password') ?: $this->secret('Enter admin password');
        
        return $this->createUser($email, $name, $password);
    }
    
    private function createInteractive()
    {
        $this->info('Creating admin user interactively...');
        
        $email = $this->ask('Enter admin email');
        $name = $this->ask('Enter admin name');
        $password = $this->secret('Enter admin password');
        
        // Ask for verification method
        $method = $this->choice(
            'Choose verification method:',
            ['email' => 'Email Verification', 'token' => 'Admin Token'],
            'email'
        );
        
        if ($method === 'token') {
            $token = $this->secret('Enter admin token');
            $validTokens = ['ITENAS_ADMIN_2024', 'SUPER_ADMIN_2024'];
            
            if (!in_array($token, $validTokens)) {
                $this->error('Invalid admin token!');
                return 1;
            }
        }
        
        return $this->createUser($email, $name, $password);
    }
    
    private function createUser($email, $name, $password)
    {
        // Validate input
        $validator = Validator::make([
            'email' => $email,
            'name' => $name,
            'password' => $password,
        ], [
            'email' => 'required|email|unique:users,email',
            'name' => 'required|string|max:255',
            'password' => 'required|string|min:8',
        ]);
        
        if ($validator->fails()) {
            foreach ($validator->errors()->all() as $error) {
                $this->error($error);
            }
            return 1;
        }
        
        // Create admin user
        $user = User::create([
            'name' => $name,
            'email' => $email,
            'password' => Hash::make($password),
            'role' => 'admin',
            'email_verified_at' => now(), // Auto verify admin emails
        ]);
        
        $this->info('✅ Admin user created successfully!');
        $this->table(
            ['Field', 'Value'],
            [
                ['Name', $user->name],
                ['Email', $user->email],
                ['Role', $user->role],
                ['Status', 'Active'],
            ]
        );
        
        $this->info('Admin can now login at: ' . url('/login'));
        
        return 0;
    }
}
