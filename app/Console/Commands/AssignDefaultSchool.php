<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\User;

class AssignDefaultSchool extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'users:assign-school {school?}';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Assign a school to users who don\'t have one';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $school = $this->argument('school');
        
        if (!$school) {
            $school = $this->ask('Enter the school name to assign to users without a school');
        }
        
        $users = User::whereNull('school')->orWhere('school', '')->get();
        
        if ($users->isEmpty()) {
            $this->info('No users without a school found.');
            return 0;
        }
        
        $this->info("Found {$users->count()} users without a school.");
        
        if (!$this->confirm("Do you want to assign '{$school}' to these users?")) {
            $this->info('Operation cancelled.');
            return 0;
        }
        
        foreach ($users as $user) {
            $user->update(['school' => $school]);
            $this->line("Updated user: {$user->pseudo} (ID: {$user->id})");
        }
        
        $this->info("Successfully assigned school '{$school}' to {$users->count()} users.");
        
        return 0;
    }
}
