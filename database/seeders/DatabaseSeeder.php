<?php

namespace Database\Seeders;

use App\Models\CommentIG;
use App\Models\PostIG;
use App\Models\UserIG;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    public function run(): void
    {
        UserIG::factory(5)
            ->create()
            ->each(function (UserIG $user) {
                PostIG::factory(3)
                    ->for($user, 'user')
                    ->create()
                    ->each(function (PostIG $post) {
                        CommentIG::factory(5)
                            ->for($post, 'post')
                            ->create();
                    });
            });
    }
}