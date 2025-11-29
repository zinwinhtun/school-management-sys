<?php

namespace App\Http\Controllers;

use App\Models\Book;
use App\Models\Student;
use App\Models\BookSell;
use App\Models\ClassType;
use Illuminate\Http\Request;
use App\Http\Requests\Book\CreateRequest;
use App\Http\Requests\Book\UpdateRequest;
use Illuminate\Support\Facades\Session; 

class BookController extends Controller
{
    protected $bookRepository;

    public function __construct(\App\Http\Repository\BookRepository $bookRepository)
    {
        $this->bookRepository = $bookRepository;
    }

    public function index(Request $request)
    {
        $query = $request->input('query');
        $classes = ClassType::get();
        $books = $this->bookRepository->getAll($query);

        return view('Pages.Book.index', compact('books', 'classes'));
    }

    public function store(CreateRequest $request)
    {
        try {
            $validated = $request->validated();

            $this->bookRepository->create($validated);

            return redirect()->route('books.index')->with('success', 'Book created successfully!');
        } catch (\Exception $e) {
            return redirect()->route('books.index')->with('error', 'An error occurred while creating the book: ' . $e->getMessage());
        }
    }

    // Edit function to show the edit form
    public function edit($id)
    {
        $book = Book::findOrFail($id);
        $classes = ClassType::all();

        return view('Pages.Book.edit', compact('book', 'classes'));
    }

    public function update(UpdateRequest $request, $id)
    {
        try {
            $validated = $request->validated();

            $this->bookRepository->update($id, $validated);

            return redirect()->route('books.index')->with('success', 'Book updated successfully!');
        } catch (\Exception $e) {
            return redirect()->back()->withErrors($e->getMessage(), 'edit_' . $id)->withInput()->with('edit_modal_id', $id);
        }
    }

    public function destroy($id)
    {
        try {
            $book = Book::findOrFail($id);
            $book->delete();

            return redirect()->route('books.index')->with('success', 'Book deleted successfully!');
        } catch (\Exception $e) {
            return redirect()->route('books.index')->with('error', 'An error occurred while deleting the book: ' . $e->getMessage());
        }
    }

    public function sellForm()
    {
        $books = Book::all();
        $students = Student::all();
        return view('Pages.Book.sell', compact('books', 'students'));
    }

    public function addToSession(Request $request)
    {
        $request->validate([
            'student_id' => 'required',
            'book_id' => 'required',
            'quantity' => 'required|integer|min:1'
        ]);

        //book stock check
        $book = Book::findOrFail($request->book_id);

        if ($book->stock <= $request->quantity) {
            return redirect()->route('books.sellForm')->with('error', 'Insufficient stock for the selected book.');
        }

        $this->bookRepository->addToSession($request);
        return redirect()->route('books.sellForm')->with('success', 'Book added to cart!');
    }

    public function sell(Request $request)
    {
        try {

            $record = $this->bookRepository->sell();

            // For AJAX + print
            if ($request->ajax() || $request->action === 'save_print') {
                return response()->json([
                    'success' => true,
                    'message' => 'Books sold successfully!',
                    'voucher_url' => route('books.print'),
                    'redirect_url' => route('books.index')
                ]);
            }

            // Normal submission
            return redirect()->route('books.index')->with('success', 'Books sold successfully!');
        } catch (\Exception $e) {

            if ($request->ajax() || $request->wantsJson()) {
                return response()->json([
                    'success' => false,
                    'message' => $e->getMessage()
                ], 500);
            }

            return back()->with('error', $e->getMessage())->withInput();
        }
    }

    public function removeFromSession($index)
    {
        $cart = session()->get('cart', []);
        if (isset($cart[$index])) {
            unset($cart[$index]);
            session()->put('cart', array_values($cart));
        }
        return redirect()->route('books.sellForm')->with('success', 'Item removed from cart successfully!');
    }

    public function clearCart()
    {
        session()->forget(['cart', 'student_id']);
        return redirect()->route('books.sellForm')->with('success', 'Cart cleared successfully!');
    }

    public function sellHistory(Request $request)
    {
        $query = BookSell::with(['student', 'book']);

        // Filters
        if ($request->filled('student_id')) {
            $query->where('student_id', $request->student_id);
        }

        if ($request->filled('book_id')) {
            $query->where('book_id', $request->book_id);
        }

        if ($request->filled('start_date') && $request->filled('end_date')) {
            $query->whereBetween('created_at', [
                $request->start_date . ' 00:00:00',
                $request->end_date . ' 23:59:59'
            ]);
        }

        $sells = $query->orderBy('created_at', 'desc')->paginate(6);

        $students = Student::all();
        $books = Book::all();

        return view('Pages.Book.history', compact('sells', 'students', 'books'));
    }

    public function printSellInvoice()
    {
        $cart = Session::get('sold_cart');   // saved before clearing
        $student = Session::get('sold_student');

        if (!$cart || !$student) {
            abort(404, 'No voucher data found.');
        }

        $voucherNo = 'G-B-' . now()->format('dmYHis');
        
        //print 
        $pdf = \Barryvdh\DomPDF\Facade\Pdf::loadView('Pages.Export.Book.voucher', [
            'cart' => $cart,
            'student' => $student,
            'voucherNo' => $voucherNo,
        ])->setPaper('A4', 'portrait');

        return $pdf->stream("voucher_for_{$student->name}_{$voucherNo}.pdf");
    }
}
