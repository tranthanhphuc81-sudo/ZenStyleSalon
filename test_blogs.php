<?php

require __DIR__.'/vendor/autoload.php';

$app = require_once __DIR__.'/bootstrap/app.php';
$app->make('Illuminate\Contracts\Console\Kernel')->bootstrap();

use App\Models\Blog;
use App\Models\User;

echo "=== Testing Blogs ===\n\n";

// Check if table exists
try {
    $count = Blog::count();
    echo "✅ Blogs table exists\n";
    echo "📊 Total blogs: $count\n\n";
    
    if ($count === 0) {
        echo "⚠️ No blogs found. Creating sample blog...\n";
        
        // Get first admin user
        $admin = User::where('role', 'Admin')->first();
        
        if ($admin) {
            $blog = Blog::create([
                'author_id' => $admin->id,
                'title' => 'Welcome to ZenStyle Salon',
                'slug' => 'welcome-to-zenstyle-salon',
                'content' => 'This is our first blog post. ZenStyle Salon is proud to bring you the best hair care and beauty services.',
                'status' => 'Published'
            ]);
            echo "✅ Sample blog created: {$blog->title}\n";
        } else {
            echo "❌ No admin user found\n";
        }
    } else {
        echo "📝 Blog list:\n";
        $blogs = Blog::with('author')->get();
        foreach ($blogs as $blog) {
            echo "  - [{$blog->status}] {$blog->title} (by {$blog->author->name})\n";
        }
    }
    
    echo "\n✅ Blog system is working!\n";
    
} catch (\Exception $e) {
    echo "❌ Error: " . $e->getMessage() . "\n";
}
