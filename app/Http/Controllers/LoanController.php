<?php

namespace App\Http\Controllers;
use App\Models\Loan;
use App\Models\Employee;
use App\Models\Category;
use App\Models\Book;
use App\Models\Customer;
use Illuminate\Http\Request;

class LoanController extends Controller
{
    public function index(Request $request)
    {
        $employee = Employee::find(session('employee_id'));

        if (!$employee) {
            return redirect('/');
        }

        $request->validate([
            'from' => 'nullable|date',
            'to' => 'nullable|date|after_or_equal:from',
        ], [
            'to.after_or_equal' => 'Beigu datums nevar būt agrāks par sākuma datumu.',
        ]);
        
        $query = Loan::with('book.category', 'customer', 'employee')->orderBy('id');

// This is the filter for category. It categorizes books. Also, I did not get the pirate token. Fuck you Tim Sweeney

        if ($request->filled('category_id')) {
            $query->whereHas('book', function ($q) use ($request) {
                $q->where('category_id', $request->category_id);
            });
        }

// This filters the date and paramaters for it Blyat.

        if ($request->filled('from')) {
            $query->whereDate('loaned_at', '>=', $request->from);
        }

        if ($request->filled('to')) {
            $query->whereDate('returned_at', '<=', $request->to);
        }

// This filters if the book is returned or still loaned. Wtf am I supposed to do with the branches. Just sitting the DB

        if ($request->returned ==='yes') {
            $query->whereNotNull('returned_at');
        } elseif ($request->returned === 'no') {
            $query->whereNull('returned_at');
        }

        return view('loans', [
            'loans' => $query->get(),
            'employee' => $employee,
            'categories' => Category::orderBy('name')->get(),
        ]);
    }

    public function create()
    {
        return view('create', [
            'books' => Book::orderBy('title')->get(),
            'categories' => Category::orderBy('name')->get(),
            'employees' => Employee::orderBy('name')->get(),
        ]);
    }

    public function store(Request $request)
    {
        $request->validate([
            'title' => 'required|exists:books,title',
            'customer_name' => 'required|max:255',
            'employee_id' => 'required|exists:employees,id',
        ], [
            'title.required' => 'Izvēlieties grāmatu.',
            'title.exists' => 'Šāda grāmata nav atrasta.',
            'customer_name.required' => 'Ierakstiet lasītāja vārdu.',
            'employee_id.required' => 'Izvēlieties darbinieku.',
        ]);

        $book = Book::where('title', $request->title)->first();
        $customer = Customer::firstOrCreate(['name' => $request->customer_name]);

        Loan::create([
            'book_id' => $book->id,
            'customer_id' => $customer->id,
            'employee_id' => $request->employee_id,
            'loaned_at' => now(),
        ]);

        return redirect('/loans');
    }

    public function edit(Loan $loan)
    {
        return view('edit', [
            'loan' => $loan->load('book', 'customer'),
            'books' => Book::orderBy('title')->get(),
            'categories' => Category::orderBy('name')->get(),
            'employees' => Employee::orderBy('name')->get(),
        ]);
    }

    public function update(Request $request, Loan $loan)
    {
        $request->validate([
            'title' => 'required|exists:books,title',
            'customer_name' => 'required|max:255',
            'employee_id' => 'required|exists:employees,id',
            'loaned_at' => 'required|date',
            'returned_at' => 'nullable|date|after_or_equal:loaned_at',
        ], [
            'title.required' => 'Izvēlieties grāmatu.',
            'title.exists' => 'Šāda grāmata nav atrasta.',
            'customer_name.required' => 'Ierakstiet lasītāja vārdu.',
            'employee_id.required' => 'Izvēlieties darbinieku.',
            'loaned_at.required' => 'Norādiet izsniegšanas datumu.',
            'returned_at.after_or_equal' => 'Atgriešanas datums nevar būt agrāks par izsniegšanas datumu.',
        ]);

        $book = Book::where('title', $request->title)->first();
        $customer = Customer::firstOrCreate(['name' => $request->customer_name]);

        $loan->update([
            'book_id' => $book->id,
            'customer_id' => $customer->id,
            'employee_id' => $request->employee_id,
            'loaned_at' => $request->loaned_at,
            'returned_at' => $request->returned_at,
        ]);

        return redirect('/loans');
    }

    public function destroy(Loan $loan)
    {
        $loan->delete();

        return redirect('/loans');
    }
}
