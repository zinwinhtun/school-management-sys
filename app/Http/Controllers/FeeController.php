<?php

namespace App\Http\Controllers;


use App\Models\Fees;
use App\Models\Student;
use App\Models\ClassType;
use Illuminate\Http\Request;
use Barryvdh\DomPDF\Facade\Pdf;
use App\Http\Repository\FeeRepository;
use App\Http\Requests\Fee\CreateRequest;
use Illuminate\Validation\ValidationException;

class FeeController extends Controller
{
    protected $fee_repo;

    public function __construct(FeeRepository $fee_repo)
    {
        $this->fee_repo = $fee_repo;
    }

    public function index(Request $request)
    {
        $query = $request->input('query');
        $status = $request->input('status'); // full_paid filter

        $fees = Fees::with(['student', 'class'])
            ->when($query, function ($q) use ($query) {
                $q->whereHas('student', function ($s) use ($query) {
                    $s->where('name', 'like', "%{$query}%")
                        ->orWhere('phone', 'like', "%{$query}%");
                })
                    ->orWhereHas('class', function ($c) use ($query) {
                        $c->where('name', 'like', "%{$query}%");
                    });
            })
            ->when($status, function ($q) use ($status) {
                if ($status == 'paid') {
                    $q->where('full_paid', true);
                } elseif ($status == 'pending') {
                    $q->where('full_paid', false);
                }
            })
            ->orderBy('created_at', 'desc')
            ->paginate(5);

        return view('Pages.Fee.index', compact('fees'));
    }

    public function collectCreate()
    {
        $students = Student::all();
        $classes = ClassType::all();
        return view('Pages.Fee.create', compact('students', 'classes'));
    }

    public function collectStore(CreateRequest $request)
    {
        try {
            $data = $request->validated();

            if ($data['amount'] > $data['total_amount']) {
                throw ValidationException::withMessages([
                    'amount' => 'Paid amount cannot be greater than total amount.'
                ]);
            }

            $fee = $this->fee_repo->collect($data);

            // For AJAX requests or print requests
            if ($request->ajax() || $request->action === 'save_print') {
                return response()->json([
                    'success' => true,
                    'message' => 'New Fee Collected Successfully!',
                    'voucher_url' => route('fees.voucher', ['id' => $fee->id, 'type' => 'collect']),
                    'redirect_url' => route('fees.index')
                ]);
            }

            return redirect()->route('fees.index')->with('success', 'New Fee Collected Successfully!');
        } catch (ValidationException $e) {
            throw $e;
        } catch (\Exception $e) {
            if ($request->ajax()) {
                return response()->json([
                    'success' => false,
                    'message' => $e->getMessage()
                ], 500);
            }
            return back()->with('error', $e->getMessage())->withInput();
        }
    }



    public function detail($id)
    {
        $fee = Fees::with('student')->findOrFail($id);

        $student = $fee->student;

        // Paginated Fee History
        $history = $fee->fee_history()->orderByDesc('id')->paginate(5);

        return view('Pages.Fee.detail', compact('fee', 'student', 'history'));
    }

    public function collect($id)
    {
        $fee = Fees::with('student', 'class')->findOrFail($id);
        return view('Pages.Fee.collect', compact('fee'));
    }

    public function addCollect(Request $request, $id)
    {
        try {
            $data = $request->validate([
                'amount'  => 'required|numeric|min:0',
                'note'  => 'nullable|string',
            ]);

            $fee = $this->fee_repo->addCollect($id, $data);

             // For AJAX requests or print requests
            if ($request->ajax() || $request->action === 'save_print') {
                return response()->json([
                    'success' => true,
                    'message' => 'New Fee Collected Successfully!',
                    'voucher_url' => route('fees.voucher', ['id' => $id, 'type' => 'collect']),
                    'redirect_url' => route('fees.index')
                ]);
            }

            // Regular form submission without print
            return redirect()->route('fees.index')->with('success', 'Fee Collected Successfully!');
        } catch (\Exception $e) {
            // AJAX error response
            if ($request->ajax()) {
                return response()->json([
                    'success' => false,
                    'message' => $e->getMessage()
                ], 500);
            }

            // Regular error response
            return back()->with('error', $e->getMessage())->withInput();
        }
    }

    public function refund($id)
    {
        $fee = Fees::with('student', 'class')->findOrFail($id);
        return view('Pages.Fee.refund', compact('fee'));
    }

    public function addRefund(Request $request, $id)
{
    try {
        $data = $request->validate([
            'amount'  => 'required|numeric|min:0',
            'note'  => 'nullable|string',
        ]);

        $fee = $this->fee_repo->addRefund($id, $data);

        // For AJAX requests or print requests
            if ($request->ajax() || $request->action === 'save_print') {
                return response()->json([
                    'success' => true,
                    'message' => 'Fee Refunded Successfully!',
                    'voucher_url' => route('fees.voucher', ['id' => $id, 'type' => 'refund']),
                    'redirect_url' => route('fees.index')
                ]);
            }

        // Regular form submission
        return redirect()->route('fees.index')->with('success', 'Fee Refunded Successfully!');
        
    } catch (\Exception $e) {
        // AJAX error response
        if ($request->ajax() || $request->wantsJson()) {
            return response()->json([
                'success' => false,
                'message' => $e->getMessage()
            ], 500);
        }
        
        // Regular error response
        return back()->with('error', $e->getMessage())->withInput();
    }
}

    public function voucher($id)
    {
        $fee = Fees::with(['student', 'class', 'fee_history'])->findOrFail($id);

        $type = request()->get('type', 'collect');

        $history = $fee->fee_history->where('type', $type)->sortByDesc('created_at')->first();
        // Generate unique voucher number G-{date}-{rundom number 5}
        $voucherNo = 'G-' . now()->format('Ymd') . '-' . strtoupper(substr(uniqid(), 0, 5));

        $pdf = Pdf::loadView('Pages.Export.Fee.voucher', [
            'fee' => $fee,
            'history' => $history,
            'type' => $type,
            'voucherNo' => $voucherNo,
        ])->setPaper('A4', 'portrait');

        return $pdf->stream("voucher_for_{$fee->student->name}_{$voucherNo}.pdf");
    }
}
