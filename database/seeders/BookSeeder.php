<?php

namespace Database\Seeders;

use App\Models\Book;
use Illuminate\Database\Seeder;

class BookSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        if (Book::query()->exists()) {
            return;
        }

        $books = [
            ['isbn' => '978-0-13-468599-1', 'title' => 'Clean Code', 'author' => 'Robert C. Martin', 'category' => 'Computer Science', 'publication_year' => 2008, 'available_copies' => 3, 'shelf' => 'A-01'],
            ['isbn' => '978-1-4919-1889-0', 'title' => 'Learning PHP, MySQL & JavaScript', 'author' => 'Robin Nixon', 'category' => 'Computer Science', 'publication_year' => 2021, 'available_copies' => 2, 'shelf' => 'A-02'],
            ['isbn' => '978-0-262-03384-8', 'title' => 'Introduction to Algorithms', 'author' => 'Thomas H. Cormen', 'category' => 'Computer Science', 'publication_year' => 2009, 'available_copies' => 0, 'shelf' => 'A-03'],
            ['isbn' => '978-0-07-338309-4', 'title' => 'Engineering Mechanics', 'author' => 'Russell C. Hibbeler', 'category' => 'Engineering', 'publication_year' => 2016, 'available_copies' => 4, 'shelf' => 'B-01'],
            ['isbn' => '978-1-118-96059-2', 'title' => 'Calculus: Early Transcendentals', 'author' => 'James Stewart', 'category' => 'Mathematics', 'publication_year' => 2015, 'available_copies' => 5, 'shelf' => 'C-01'],
            ['isbn' => '978-9-99-635712-4', 'title' => 'Tum Teav', 'author' => 'Preah Botumthera Som', 'category' => 'Khmer Literature', 'publication_year' => 2005, 'available_copies' => 6, 'shelf' => 'D-01'],
            ['isbn' => '978-0-19-431251-3', 'title' => 'Oxford Practice Grammar', 'author' => 'John Eastwood', 'category' => 'English', 'publication_year' => 2019, 'available_copies' => 0, 'shelf' => 'E-01'],
            ['isbn' => '978-0-13-235088-4', 'title' => 'The Pragmatic Programmer', 'author' => 'David Thomas', 'category' => 'Computer Science', 'publication_year' => 2019, 'available_copies' => 3, 'shelf' => 'A-04'],
            ['isbn' => '978-0-596-00712-6', 'title' => 'Head First Design Patterns', 'author' => 'Eric Freeman', 'category' => 'Computer Science', 'publication_year' => 2020, 'available_copies' => 2, 'shelf' => 'A-05'],
            ['isbn' => '978-1-4493-7332-0', 'title' => 'Designing Data-Intensive Applications', 'author' => 'Martin Kleppmann', 'category' => 'Computer Science', 'publication_year' => 2017, 'available_copies' => 4, 'shelf' => 'A-06'],
            ['isbn' => '978-0-13-110362-7', 'title' => 'The C Programming Language', 'author' => 'Brian W. Kernighan', 'category' => 'Computer Science', 'publication_year' => 1988, 'available_copies' => 2, 'shelf' => 'A-07'],
            ['isbn' => '978-0-201-63361-0', 'title' => 'Design Patterns', 'author' => 'Erich Gamma', 'category' => 'Computer Science', 'publication_year' => 1994, 'available_copies' => 1, 'shelf' => 'A-08'],
            ['isbn' => '978-1-4920-5635-5', 'title' => 'Fluent Python', 'author' => 'Luciano Ramalho', 'category' => 'Computer Science', 'publication_year' => 2022, 'available_copies' => 3, 'shelf' => 'A-09'],
            ['isbn' => '978-1-0981-0403-0', 'title' => 'Learning SQL', 'author' => 'Alan Beaulieu', 'category' => 'Computer Science', 'publication_year' => 2020, 'available_copies' => 5, 'shelf' => 'A-10'],
            ['isbn' => '978-0-07-339787-0', 'title' => 'Mechanics of Materials', 'author' => 'Ferdinand P. Beer', 'category' => 'Engineering', 'publication_year' => 2020, 'available_copies' => 3, 'shelf' => 'B-02'],
            ['isbn' => '978-0-13-444432-1', 'title' => 'Electric Circuits', 'author' => 'James W. Nilsson', 'category' => 'Engineering', 'publication_year' => 2019, 'available_copies' => 2, 'shelf' => 'B-03'],
            ['isbn' => '978-1-119-40971-7', 'title' => 'Fundamentals of Thermodynamics', 'author' => 'Claus Borgnakke', 'category' => 'Engineering', 'publication_year' => 2019, 'available_copies' => 4, 'shelf' => 'B-04'],
            ['isbn' => '978-0-07-339817-4', 'title' => 'Fluid Mechanics', 'author' => 'Frank M. White', 'category' => 'Engineering', 'publication_year' => 2021, 'available_copies' => 0, 'shelf' => 'B-05'],
            ['isbn' => '978-0-13-474335-6', 'title' => 'Structural Analysis', 'author' => 'Russell C. Hibbeler', 'category' => 'Engineering', 'publication_year' => 2018, 'available_copies' => 3, 'shelf' => 'B-06'],
            ['isbn' => '978-0-980-23277-6', 'title' => 'Introduction to Linear Algebra', 'author' => 'Gilbert Strang', 'category' => 'Mathematics', 'publication_year' => 2016, 'available_copies' => 4, 'shelf' => 'C-02'],
            ['isbn' => '978-0-07-338309-9', 'title' => 'Discrete Mathematics and Its Applications', 'author' => 'Kenneth H. Rosen', 'category' => 'Mathematics', 'publication_year' => 2018, 'available_copies' => 5, 'shelf' => 'C-03'],
            ['isbn' => '978-0-321-79426-0', 'title' => 'Probability and Statistics for Engineering', 'author' => 'Jay L. Devore', 'category' => 'Mathematics', 'publication_year' => 2015, 'available_copies' => 2, 'shelf' => 'C-04'],
            ['isbn' => '978-0-13-468955-5', 'title' => 'Elementary Differential Equations', 'author' => 'William E. Boyce', 'category' => 'Mathematics', 'publication_year' => 2017, 'available_copies' => 3, 'shelf' => 'C-05'],
            ['isbn' => '978-9-99-635714-8', 'title' => 'Sophat', 'author' => 'Rim Kin', 'category' => 'Khmer Literature', 'publication_year' => 2010, 'available_copies' => 4, 'shelf' => 'D-02'],
            ['isbn' => '978-9-99-635715-5', 'title' => 'Phka Srapon', 'author' => 'Nou Hach', 'category' => 'Khmer Literature', 'publication_year' => 2011, 'available_copies' => 5, 'shelf' => 'D-03'],
            ['isbn' => '978-9-99-635716-2', 'title' => 'Kolab Pailin', 'author' => 'Nhok Them', 'category' => 'Khmer Literature', 'publication_year' => 2009, 'available_copies' => 3, 'shelf' => 'D-04'],
            ['isbn' => '978-9-99-635717-9', 'title' => 'Mealea Duong Chet', 'author' => 'Nou Hach', 'category' => 'Khmer Literature', 'publication_year' => 2012, 'available_copies' => 2, 'shelf' => 'D-05'],
            ['isbn' => '978-0-521-18906-4', 'title' => 'English Grammar in Use', 'author' => 'Raymond Murphy', 'category' => 'English', 'publication_year' => 2019, 'available_copies' => 6, 'shelf' => 'E-02'],
            ['isbn' => '978-1-108-45765-1', 'title' => 'Academic Writing for Graduate Students', 'author' => 'John M. Swales', 'category' => 'English', 'publication_year' => 2018, 'available_copies' => 3, 'shelf' => 'E-03'],
            ['isbn' => '978-0-19-479846-4', 'title' => 'Oxford Advanced Learner Dictionary', 'author' => 'A. S. Hornby', 'category' => 'English', 'publication_year' => 2020, 'available_copies' => 4, 'shelf' => 'E-04'],
        ];

        Book::query()->insert($books);
    }
}
