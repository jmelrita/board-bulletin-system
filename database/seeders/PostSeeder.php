<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Post;
use Carbon\Carbon;

class PostSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $posts = [
            [
                'name' => 'John Doe',
                'subject' => 'Welcome to our Blog System',
                'message' => 'This is the first post in our new blog system. We are excited to share our thoughts and ideas with you. This system allows users to create, read, update, and delete posts with file attachments.',
                'created_at' => Carbon::now(),
                'updated_at' => Carbon::now(),
            ],
            [
                'name' => 'Jane Smith',
                'subject' => 'Laravel Development Tips',
                'message' => 'Laravel is a powerful PHP framework that makes web development enjoyable and creative. Here are some tips for getting started with Laravel development. Always use migrations for database changes, utilize Eloquent ORM for database operations, and follow the MVC pattern.',
                'created_at' => Carbon::now()->subHours(2),
                'updated_at' => Carbon::now()->subHours(2),
            ],
            [
                'name' => 'Mike Johnson',
                'subject' => 'File Upload Best Practices',
                'message' => 'When implementing file uploads in web applications, security should be your top priority. Always validate file types, limit file sizes, and store files outside the web root when possible. Use unique filenames to prevent conflicts.',
                'created_at' => Carbon::now()->subHours(5),
                'updated_at' => Carbon::now()->subHours(5),
            ],
            [
                'name' => 'Sarah Wilson',
                'subject' => 'Database Design Principles',
                'message' => 'Good database design is crucial for application performance and maintainability. Follow normalization rules, use appropriate data types, create proper indexes, and always backup your data regularly.',
                'created_at' => Carbon::now()->subDays(1),
                'updated_at' => Carbon::now()->subDays(1),
            ],
            [
                'name' => 'David Brown',
                'subject' => 'Web Security Fundamentals',
                'message' => 'Web security is not optional in today\'s digital world. Implement proper authentication, use HTTPS, validate all inputs, protect against SQL injection, and keep your dependencies updated.',
                'created_at' => Carbon::now()->subDays(2),
                'updated_at' => Carbon::now()->subDays(2),
            ],
            [
                'name' => 'Emily Davis',
                'subject' => 'User Experience Design',
                'message' => 'Creating intuitive user interfaces is an art and science. Focus on user needs, keep designs simple and clean, provide clear navigation, and always test with real users.',
                'created_at' => Carbon::now()->subDays(3),
                'updated_at' => Carbon::now()->subDays(3),
            ],
            [
                'name' => 'Robert Taylor',
                'subject' => 'API Development Guidelines',
                'message' => 'RESTful APIs should be consistent, well-documented, and follow standard HTTP methods. Use proper status codes, implement rate limiting, and provide clear error messages.',
                'created_at' => Carbon::now()->subDays(4),
                'updated_at' => Carbon::now()->subDays(4),
            ],
            [
                'name' => 'Lisa Anderson',
                'subject' => 'Testing Your Applications',
                'message' => 'Testing is essential for maintaining code quality. Write unit tests for individual functions, integration tests for component interactions, and end-to-end tests for user workflows.',
                'created_at' => Carbon::now()->subDays(5),
                'updated_at' => Carbon::now()->subDays(5),
            ],
            [
                'name' => 'Chris Martinez',
                'subject' => 'Performance Optimization',
                'message' => 'Application performance affects user experience and business success. Optimize database queries, use caching strategies, minimize HTTP requests, and compress assets.',
                'created_at' => Carbon::now()->subDays(6),
                'updated_at' => Carbon::now()->subDays(6),
            ],
            [
                'name' => 'Amanda White',
                'subject' => 'Version Control with Git',
                'message' => 'Git is an essential tool for developers. Use meaningful commit messages, create feature branches, review code before merging, and maintain a clean commit history.',
                'created_at' => Carbon::now()->subDays(7),
                'updated_at' => Carbon::now()->subDays(7),
            ],
            [
                'name' => 'Kevin Lee',
                'subject' => 'Deployment Strategies',
                'message' => 'Deploying applications safely requires planning and automation. Use staging environments, implement CI/CD pipelines, monitor application health, and have rollback plans ready.',
                'created_at' => Carbon::now()->subDays(8),
                'updated_at' => Carbon::now()->subDays(8),
            ],
            [
                'name' => 'Rachel Green',
                'subject' => 'Code Documentation',
                'message' => 'Good documentation saves time and reduces confusion. Write clear comments, maintain README files, document APIs thoroughly, and keep documentation up to date.',
                'created_at' => Carbon::now()->subDays(9),
                'updated_at' => Carbon::now()->subDays(9),
            ],
        ];

        foreach ($posts as $post) {
            Post::create($post);
        }
    }
}
