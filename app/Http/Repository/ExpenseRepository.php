<?php

namespace App\Http\Repository;

use Exception;
use App\Models\User;
use App\Models\Account;
use App\Models\Expenses;
use App\Models\JournalEntry;
use App\Models\JournalPosting;
use Illuminate\Support\Facades\DB;

class ExpenseRepository
{

    protected $model;

    public function __construct(Expenses $model)
    {
        $this->model = $model;
    }

    public function all($search = null)
    {
        $query = $this->model::with('user')->latest();

        $admin_id = User::where('role', 'admin')->get('id');
        // Role check not to show expenses created by admin when logged in user is not admin
        if (auth()->user()->role !== 'admin') {
            $query->whereNotIn('user_id', $admin_id);
        }

        // Search filter
        if ($search) {
            $query->where('title', 'like', "%{$search}%")
                ->orWhere('amount', 'like', "%{$search}%")
                ->orWhereHas('user', function ($q) use ($search) {
                    $q->where('name', 'like', "%{$search}%");
                });
        }

        return $query->paginate(5);
    }


    public function create(array $data)
    {
        DB::beginTransaction();
        try {
            $expenses =  $this->model::create($data);
            //Accounting Logic 
            $asset_account = Account::where('code', '1001')->first();
            $expenses_account = Account::where('code', '5002')->first();

            $journalEntry = JournalEntry::create([
                'date' => now(),
                'description' => "Expense added for : $expenses->title",
                'reference_id' => $expenses->id,
                'reference_type' => Expenses::class,
            ]);

            // Debit Expenses
            JournalPosting::create([
                'journal_entry_id' => $journalEntry->id,
                'account_id' => $expenses_account->id,
                'debit' =>  $expenses->amount,
                'credit' => 0,
            ]);

            // Credit Asset
            JournalPosting::create([
                'journal_entry_id' => $journalEntry->id,
                'account_id' => $asset_account->id,
                'debit' => 0,
                'credit' => $expenses->amount,
            ]);

            DB::commit();
            return $expenses;
        } catch (\Exception $e) {
            DB::rollback();
            return redirect()->route('expenses.index')->with('error', $e->getMessage());
        }
    }

    public function update(array $data, string $id)
    {
        DB::beginTransaction();

        try {
            $expense = $this->model::findOrFail($id);
            $oldAmount = $expense->amount;

            // Update expense
            $expense->update($data);

            $asset_account = Account::where('code', '1001')->first();
            $expenses_account = Account::where('code', '5002')->first();

            // Find existing journal entry
            $journalEntry = JournalEntry::where('reference_id', $expense->id)->where('reference_type', Expenses::class)->first();

            if ($journalEntry) {
                // Update description if needed
                $journalEntry->update([
                    'description' => "Expense added for : $expense->title",
                ]);

                // Update journal postings
                $debitPosting = JournalPosting::where('journal_entry_id', $journalEntry->id)->where('account_id', $expenses_account->id)->first();

                $creditPosting = JournalPosting::where('journal_entry_id', $journalEntry->id)->where('account_id', $asset_account->id)->first();

                if ($debitPosting && $creditPosting) {
                    $debitPosting->update(['debit' => $expense->amount]);
                    $creditPosting->update(['credit' => $expense->amount]);
                }
            }

            DB::commit();
            return $expense;
        } catch (\Exception $e) {
            DB::rollback();
            return redirect()->route('expenses.index')->with('error', $e->getMessage());
        }
    }

    public function delete($id)
    {
        DB::beginTransaction();
        try {
            $expense = $this->model::findOrFail($id);

            // Accounting accounts
            $asset_account = Account::where('code', '1001')->first();
            $expenses_account = Account::where('code', '5002')->first();

            // Find existing journal entry
            $journalEntry = JournalEntry::where('reference_id', $expense->id)
                ->where('reference_type', Expenses::class)
                ->first();

            if ($journalEntry) {
                // Delete all related journal postings first
                JournalPosting::where('journal_entry_id', $journalEntry->id)->delete();

                // Delete journal entry itself
                $journalEntry->delete();
            }

            // Delete the expense
            $expense->delete();

            DB::commit();
            return true; // success
        } catch (\Exception $e) {
            DB::rollback();
            return redirect()->route('expenses.index')->with('error', $e->getMessage());
        }
    }
}
