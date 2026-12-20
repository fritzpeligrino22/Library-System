<?php

namespace Database\Seeders;

use App\Models\Book;
use App\Models\Category;
use Illuminate\Database\Seeder;

class BookSeeder extends Seeder
{
    public function run(): void
    {
        // [title, author, year, category, description]
        $books = [
            ['Noli Me Tangere', 'Jose Rizal', 1887, 'Filipiniana', 'A novel about Crisostomo Ibarra, who returns home and uncovers the abuses of colonial rule.'],
            ['El Filibusterismo', 'Jose Rizal', 1891, 'Filipiniana', 'The darker sequel to Noli Me Tangere.'],
            ['Ibong Adarna', 'Anonymous', null, 'Filipiniana', 'A folk epic about three princes who search for the magical Adarna bird.'],
            ['Mga Ibong Mandaragit', 'Amado V. Hernandez', 1969, 'Filipiniana', 'A novel about land, power, and the struggle of ordinary Filipinos.'],
            ['Banaag at Sikat', 'Lope K. Santos', 1906, 'Filipiniana', 'A classic Tagalog novel about social classes and justice.'],
            ['Smaller and Smaller Circles', 'F.H. Batacan', 2002, 'Filipiniana', 'Two Jesuit priests investigate a series of murders in Manila.'],
            ['Ilustrado', 'Miguel Syjuco', 2010, 'Filipiniana', 'A writer searches for the truth behind the disappearance of a famous author.'],

            ['The Kite Runner', 'Khaled Hosseini', 2003, 'Fiction', 'A story of friendship, guilt, and redemption set in Afghanistan.'],
            ['Little Women', 'Louisa May Alcott', 1868, 'Fiction', 'The lives and dreams of the four March sisters.'],
            ['Life of Pi', 'Yann Martel', 2001, 'Fiction', 'A boy survives at sea with a Bengal tiger.'],
            ['The Catcher in the Rye', 'J.D. Salinger', 1951, 'Fiction', 'Holden Caulfield wanders New York after leaving school.'],

            ['The Lion, the Witch and the Wardrobe', 'C.S. Lewis', 1950, 'Fantasy', 'Four children discover the magical land of Narnia.'],
            ['A Game of Thrones', 'George R.R. Martin', 1996, 'Fantasy', 'Noble families fight for control of the Iron Throne.'],
            ['The Lightning Thief', 'Rick Riordan', 2005, 'Fantasy', 'Percy Jackson learns he is the son of a Greek god.'],
            ['The Hunger Games', 'Suzanne Collins', 2008, 'Fantasy', 'Katniss Everdeen volunteers to fight in a deadly televised competition.'],

            ['On the Origin of Species', 'Charles Darwin', 1859, 'Science', 'The foundational work on evolution by natural selection.'],
            ['The Double Helix', 'James D. Watson', 1968, 'Science', 'A personal account of the discovery of the structure of DNA.'],
            ['Astrophysics for People in a Hurry', 'Neil deGrasse Tyson', 2017, 'Science', 'The universe explained in short, easy chapters.'],

            ['The Diary of a Young Girl', 'Anne Frank', 1947, 'History', 'The diary of a Jewish girl in hiding during World War II.'],
            ['A People\'s History of the United States', 'Howard Zinn', 1980, 'History', 'American history told from the view of ordinary people.'],
            ['The Philippines: A Past Revisited', 'Renato Constantino', 1975, 'History', 'A history of the Philippines from a Filipino point of view.'],

            ['Code Complete', 'Steve McConnell', 1993, 'Technology', 'A practical guide to software construction.'],
            ['Eloquent JavaScript', 'Marijn Haverbeke', 2011, 'Technology', 'A modern introduction to programming with JavaScript.'],
            ['Don\'t Make Me Think', 'Steve Krug', 2000, 'Technology', 'A common sense approach to web usability.'],

            ['The 7 Habits of Highly Effective People', 'Stephen R. Covey', 1989, 'Self-Help', 'Seven habits for personal and professional effectiveness.'],
            ['Deep Work', 'Cal Newport', 2016, 'Self-Help', 'Rules for focused success in a distracted world.'],
            ['Mindset', 'Carol S. Dweck', 2006, 'Self-Help', 'How a growth mindset can change the way you learn.'],
        ];

        foreach ($books as [$title, $author, $year, $category, $description]) {
            Book::create([
                'title'       => $title,
                'author'      => $author,
                'year'        => $year,
                'description' => $description,
                'category_id' => Category::where('name', $category)->value('id'),
            ]);
        }
    }
}
