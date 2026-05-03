<?php

namespace Database\Seeders;

// use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\User;
use App\Models\Category;
use App\Models\Post;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        User::create([
            "name" => "Muhammad Ryan Handhika Susanto",
            "username" => "ryanhandhika",
            "email" => "ryanhandika712@gmail.com",
            "password" => bcrypt("password")
        ]);

        // User::create([
        //     "name" => "Reza Khoirul Wijaya Putra",
        //     "email" => "rezawp@gmail.com",
        //     "password" => bcrypt("rezawp123")
        // ]);

        User::factory(3)->create();
        
        Category::create([
            "name" => "Web Programming",
            "slug" => "web-programming"
        ]);

        Category::create([
            "name" => "Data Analyst",
            "slug" => "data-analyst"
        ]);

        Category::create([
            "name" => "Personal",
            "slug" => "personal"
        ]);

        Post::factory(20)->create();

        // Post::create([
        //     "title" => "Judul Ke-1",
        //     "slug" => "judul-ke-1",
        //     "excerpt" => "Lorem ipsum dolor sit amet consectetur adipisicing elit. Ipsam mollitia doloremque maxime voluptas repellat ex hic harum non, nisi soluta quidem dolorum fugiat, architecto rerum amet necessitatibus iusto corrupti quisquam eligendi veniam perferendis minus.",
        //     "body" => "<p>Lorem ipsum dolor sit amet consectetur adipisicing elit. Ipsam mollitia doloremque maxime voluptas repellat ex hic harum non, nisi soluta quidem dolorum fugiat, architecto rerum amet necessitatibus iusto corrupti quisquam eligendi veniam perferendis minus.</p> <p>Eligendi, aliquam veritatis voluptatum natus tempore tenetur dignissimos similique praesentium quidem modi quasi, soluta aut labore esse asperiores suscipit vel! Ab quos id delectus neque amet, impedit quidem veritatis doloribus accusamus. Repudiandae laborum hic sint fuga voluptatibus? Ex corporis labore nemo, magnam omnis laboriosam voluptatum consequuntur saepe, reiciendis placeat sint suscipit excepturi. Tenetur molestias aliquam odit nisi perferendis in modi harum dicta nesciunt. Sapiente, soluta perferendis?</p>",
        //     "category_id" => 1,
        //     "user_id" => 1
        // ]);

        // Post::create([
        //     "title" => "Judul Ke-2",
        //     "slug" => "judul-ke-2",
        //     "excerpt" => "Lorem ipsum dolor sit amet consectetur adipisicing elit. Ipsam mollitia doloremque maxime voluptas repellat ex hic harum non, nisi soluta quidem dolorum fugiat, architecto rerum amet necessitatibus iusto corrupti quisquam eligendi veniam perferendis minus.",
        //     "body" => "<p>Lorem ipsum dolor sit amet consectetur adipisicing elit. Ipsam mollitia doloremque maxime voluptas repellat ex hic harum non, nisi soluta quidem dolorum fugiat, architecto rerum amet necessitatibus iusto corrupti quisquam eligendi veniam perferendis minus.</p> <p>Eligendi, aliquam veritatis voluptatum natus tempore tenetur dignissimos similique praesentium quidem modi quasi, soluta aut labore esse asperiores suscipit vel! Ab quos id delectus neque amet, impedit quidem veritatis doloribus accusamus. Repudiandae laborum hic sint fuga voluptatibus? Ex corporis labore nemo, magnam omnis laboriosam voluptatum consequuntur saepe, reiciendis placeat sint suscipit excepturi. Tenetur molestias aliquam odit nisi perferendis in modi harum dicta nesciunt. Sapiente, soluta perferendis?</p>",
        //     "category_id" => 1,
        //     "user_id" => 1
        // ]);

        // Post::create([
        //     "title" => "Judul Ke-3",
        //     "slug" => "judul-ke-3",
        //     "excerpt" => "Lorem ipsum dolor sit amet consectetur adipisicing elit. Ipsam mollitia doloremque maxime voluptas repellat ex hic harum non, nisi soluta quidem dolorum fugiat, architecto rerum amet necessitatibus iusto corrupti quisquam eligendi veniam perferendis minus.",
        //     "body" => "<p>Lorem ipsum dolor sit amet consectetur adipisicing elit. Ipsam mollitia doloremque maxime voluptas repellat ex hic harum non, nisi soluta quidem dolorum fugiat, architecto rerum amet necessitatibus iusto corrupti quisquam eligendi veniam perferendis minus.</p> <p>Eligendi, aliquam veritatis voluptatum natus tempore tenetur dignissimos similique praesentium quidem modi quasi, soluta aut labore esse asperiores suscipit vel! Ab quos id delectus neque amet, impedit quidem veritatis doloribus accusamus. Repudiandae laborum hic sint fuga voluptatibus? Ex corporis labore nemo, magnam omnis laboriosam voluptatum consequuntur saepe, reiciendis placeat sint suscipit excepturi. Tenetur molestias aliquam odit nisi perferendis in modi harum dicta nesciunt. Sapiente, soluta perferendis?</p>",
        //     "category_id" => 2,
        //     "user_id" => 2
        // ]);

        // Post::create([
        //     "title" => "Judul Ke-4",
        //     "slug" => "judul-ke-4",
        //     "excerpt" => "Lorem ipsum dolor sit amet consectetur adipisicing elit. Ipsam mollitia doloremque maxime voluptas repellat ex hic harum non, nisi soluta quidem dolorum fugiat, architecto rerum amet necessitatibus iusto corrupti quisquam eligendi veniam perferendis minus.",
        //     "body" => "<p>Lorem ipsum dolor sit amet consectetur adipisicing elit. Ipsam mollitia doloremque maxime voluptas repellat ex hic harum non, nisi soluta quidem dolorum fugiat, architecto rerum amet necessitatibus iusto corrupti quisquam eligendi veniam perferendis minus.</p> <p>Eligendi, aliquam veritatis voluptatum natus tempore tenetur dignissimos similique praesentium quidem modi quasi, soluta aut labore esse asperiores suscipit vel! Ab quos id delectus neque amet, impedit quidem veritatis doloribus accusamus. Repudiandae laborum hic sint fuga voluptatibus? Ex corporis labore nemo, magnam omnis laboriosam voluptatum consequuntur saepe, reiciendis placeat sint suscipit excepturi. Tenetur molestias aliquam odit nisi perferendis in modi harum dicta nesciunt. Sapiente, soluta perferendis?</p>",
        //     "category_id" => 2,
        //     "user_id" => 2
        // ]);
    }
}
