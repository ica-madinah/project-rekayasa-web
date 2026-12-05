<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Project;

class Projectseeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        //
        $projects = [
            [
                'title' => 'Project 1',
                'description' => 'Deskripsi Project 1',
                'teknologi' => 'PHP, Laravel',
                'image' => 'project1.jpg',
                'status' => 'selesai',
            ],
            [
                'title' => 'Project 2',
                'description' => 'Deskripsi Project 2',
                'teknologi' => 'JavaScript, React',
                'image' => 'project2.jpg',
                'status' => 'selesai',
            ],
            [
                'title' => 'Project 3',
                'description' => 'Deskripsi Project 3',
                'teknologi' => 'Python, Django',
                'image' => 'project3.jpg',
                'status' => 'selesai',
            ],

            [
                'title' => 'Project 4',
                'description' => 'Deskripsi Project 4',
                'teknologi' => 'Java, Spring Boot',
                'image' => 'project4.jpg',
                'status' => 'selesai',
            ],
            [
                'title' => 'Project 5',
                'description' => 'Deskripsi Project 5',
                'teknologi' => 'C#, .NET Core',
                'image' => 'project5.jpg',
                'status' => 'selesai',
            ],

            [
                'title' => 'Project 6',
                'description' => 'Deskripsi Project 6',
                'teknologi' => 'Ruby, Ruby on Rails',
                'image' => 'project6.jpg',
                'status' => 'selesai',
            ],
            [
                'title' => 'Project 7',
                'description' => 'Deskripsi Project 7',
                'teknologi' => 'Go, Gin',
                'image' => 'project7.jpg',
                'status' => 'selesai',
            ],
            [
                'title' => 'Project 8',
                'description' => 'Deskripsi Project 8',
                'teknologi' => 'Swift, iOS Development',
                'image' => 'project8.jpg',
                'status' => 'selesai',
            ],
        ];

        foreach ($projects as $project) {
            project::create($project);
        }
    }
}