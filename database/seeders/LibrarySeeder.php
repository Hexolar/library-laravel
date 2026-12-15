<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class LibrarySeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
    /*
    DB::table('branches')->insert([
        ['name' => 'Centrālā bibliotēka'],
        ['name' => 'Pārdaugavas filiāle'],
        ['name' => 'Teikas filiāle'],
    ]);

    DB::table('categories')->insert([
        ['name' => 'Daiļliteratūra'],
        ['name' => 'Zinātniskā fantastika'],
        ['name' => 'Detektīvi'],
        ['name' => 'Vēsture'],
        ['name' => 'Bērnu literatūra'],
        ['name' => 'Dzeja'],
        ['name' => 'Biogrāfijas'],
        ['name' => 'Zinātne'],
    ]);

    DB::table('books')->insert([
        ['category_id' => 1, 'branch_id' => 1, 'title' => 'Mērnieku laiki', 'author' => 'Reinis Kaudzīte, Matīss Kaudzīte', 'copies' => 4],
        ['category_id' => 6, 'branch_id' => 1, 'title' => 'Lāčplēsis', 'author' => 'Andrejs Pumpurs', 'copies' => 3],
        ['category_id' => 2, 'branch_id' => 1, 'title' => 'Ceļojums uz Marsu', 'author' => 'Jānis Bērziņš', 'copies' => 2],
        ['category_id' => 3, 'branch_id' => 1, 'title' => 'Nāve Vecrīgā', 'author' => 'Anita Ozola', 'copies' => 5],
        ['category_id' => 4, 'branch_id' => 1, 'title' => 'Latvijas vēsture īsumā', 'author' => 'Pēteris Krūmiņš', 'copies' => 6],
        ['category_id' => 5, 'branch_id' => 1, 'title' => 'Sprīdītis', 'author' => 'Anna Brigadere', 'copies' => 3],
        ['category_id' => 7, 'branch_id' => 1, 'title' => 'Raiņa dzīve', 'author' => 'Ilze Liepiņa', 'copies' => 1],
        ['category_id' => 8, 'branch_id' => 1, 'title' => 'Kā darbojas Visums', 'author' => 'Andris Kalniņš', 'copies' => 2],
    ]);

    DB::table('employees')->insert([
        ['name' => 'Laura Ozoliņa', 'email' => 'laura.ozolina@biblioteka.lv', 'status' => 'available', 'phone' => '26145873'],
        ['name' => 'Mārtiņš Kalniņš', 'email' => 'martins.kalnins@biblioteka.lv', 'status' => 'available', 'phone' => '29384712'],
        ['name' => 'Inese Bērziņa', 'email' => 'inese.berzina@biblioteka.lv', 'status' => 'available', 'phone' => '22617940'],
        ['name' => 'Edgars Liepiņš', 'email' => 'edgars.liepins@biblioteka.lv', 'status' => 'unavailable', 'phone' => '27759031'],
        ['name' => 'Dace Krūmiņa', 'email' => 'dace.krumina@biblioteka.lv', 'status' => 'available', 'phone' => '28402296'],
        ['name' => 'Aivars Vītols', 'email' => 'aivars.vitols@biblioteka.lv', 'status' => 'available', 'phone' => '25938174'],
    ]);

    DB::table('customers')->insert([
        ['name' => 'Anna Zariņa', 'email' => 'anna.zarina@epasts.lv'],
        ['name' => 'Jānis Ozols', 'email' => 'janis.ozols@epasts.lv'],
        ['name' => 'Kristīne Sproģe', 'email' => 'kristine.sproge@epasts.lv'],
        ['name' => 'Roberts Jansons', 'email' => 'roberts.jansons@epasts.lv'],
        ['name' => 'Līga Āboliņa', 'email' => 'liga.abolina@epasts.lv'],
        ['name' => 'Artūrs Circenis', 'email' => 'arturs.circenis@epasts.lv'],
        ['name' => 'Elīna Vilks', 'email' => 'elina.vilks@epasts.lv'],
        ['name' => 'Gatis Rozītis', 'email' => 'gatis.rozitis@epasts.lv'],
    ]);

    DB::table('loans')->insert([
        ['book_id' => 5, 'customer_id' => 3, 'employee_id' => 2, 'loaned_at' => '2026-11-20', 'returned_at' => '2026-12-01'],
        ['book_id' => 1, 'customer_id' => 7, 'employee_id' => 4, 'loaned_at' => '2026-11-25', 'returned_at' => null],
        ['book_id' => 7, 'customer_id' => 1, 'employee_id' => 1, 'loaned_at' => '2026-12-02', 'returned_at' => null],
        ['book_id' => 3, 'customer_id' => 5, 'employee_id' => 6, 'loaned_at' => '2026-11-10', 'returned_at' => '2026-11-24'],
        ['book_id' => 8, 'customer_id' => 2, 'employee_id' => 3, 'loaned_at' => '2026-12-05', 'returned_at' => null],
    ]);
    */
    }
}
