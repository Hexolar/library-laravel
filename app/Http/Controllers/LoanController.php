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
        return view('loans-create', [
            'books' => Book::orderBy('title')->get(),
            'categories' => Category::orderBy('name')->get(),
            'employees' => Employee::orderBy('name')->get(),
        ]);
    }
}
