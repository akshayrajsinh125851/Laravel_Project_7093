<?php

namespace Database\Seeders;

use App\Models\Contest;
use App\Models\Participant;
use App\Models\Problem;
use App\Models\Submission;
use App\Models\User;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        User::updateOrCreate(['email' => 'admin@example.com'], [
            'name' => 'Admin', 'password' => bcrypt('admin12345'), 'is_admin' => true,
        ]);

        $c1 = Contest::create(['title' => 'Winter Code Sprint 2026', 'description' => 'Beginner friendly warm-up contest.',
            'start_time' => now()->subHour(), 'end_time' => now()->addDays(2)]);
        $c2 = Contest::create(['title' => 'Algorithm Masters Cup', 'description' => 'Advanced data structures and algorithms.',
            'start_time' => now()->addDays(10), 'end_time' => now()->addDays(10)->addHours(3)]);
        Contest::create(['title' => 'Autumn Challenge 2026', 'description' => 'Finished contest kept for records.',
            'start_time' => now()->subDays(20), 'end_time' => now()->subDays(19)]);

        $p1 = Problem::create(['contest_id' => $c1->id, 'title' => 'Sum of Two Numbers', 'statement' => 'Read two integers and print their sum.',
            'sample_input' => '2 3', 'sample_output' => '5', 'difficulty' => 'Easy', 'points' => 100]);
        $p2 = Problem::create(['contest_id' => $c1->id, 'title' => 'Palindrome Check', 'statement' => 'Print YES if the string is a palindrome, else NO.',
            'sample_input' => 'level', 'sample_output' => 'YES', 'difficulty' => 'Medium', 'points' => 200]);
        Problem::create(['contest_id' => $c2->id, 'title' => 'Shortest Path', 'statement' => 'Find the shortest path in a weighted graph.',
            'sample_input' => '4 5 ...', 'sample_output' => '7', 'difficulty' => 'Hard', 'points' => 500]);

        $aUser = User::updateOrCreate(['email' => 'aarav@example.com'], ['name' => 'Aarav Patel', 'password' => bcrypt('password123'), 'is_admin' => false]);
        $a = Participant::create(['user_id' => $aUser->id, 'name' => 'Aarav Patel', 'email' => 'aarav@example.com', 'college' => 'RK University']);
        $b = Participant::create(['name' => 'Diya Shah', 'email' => 'diya@example.com', 'college' => 'Marwadi University']);
        $c = Participant::create(['name' => 'Kabir Mehta', 'email' => 'kabir@example.com', 'college' => 'Atmiya University']);
        $c1->participants()->attach([$a->id, $b->id, $c->id]);

        $code = "a, b = map(int, input().split())\nprint(a + b)";
        Submission::create(['participant_id' => $a->id, 'problem_id' => $p1->id, 'language' => 'Python', 'code' => $code, 'status' => 'Accepted', 'score' => 100]);
        Submission::create(['participant_id' => $a->id, 'problem_id' => $p2->id, 'language' => 'Python', 'code' => 'print("YES")', 'status' => 'Accepted', 'score' => 200]);
        Submission::create(['participant_id' => $b->id, 'problem_id' => $p1->id, 'language' => 'C++', 'code' => 'int main(){}', 'status' => 'Wrong Answer', 'score' => 0]);
        Submission::create(['participant_id' => $b->id, 'problem_id' => $p1->id, 'language' => 'Python', 'code' => $code, 'status' => 'Accepted', 'score' => 100]);
    }
}
