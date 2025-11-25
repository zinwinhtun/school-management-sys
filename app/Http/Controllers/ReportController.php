<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Http\Repository\ReportRepository;
use Maatwebsite\Excel\Facades\Excel;
use App\Exports\CashbookExport;
use App\Exports\IncomeExport;
use App\Exports\TrialExport;

class ReportController extends Controller
{
    protected $report_repo;

    public function __construct(ReportRepository $report_repo)
    {
        $this->report_repo = $report_repo;
    }

    public function index()
    {
        return view('Pages.Report.index');
    }

    // CASHBOOK
    public function cashbook(Request $req)
    {
        $data = $this->report_repo->cashbook($req->from, $req->to, 5);
        return view('Pages.Report.cashbook', $data);
    }

    // INCOME REPORT
    public function income(Request $req)
    {
        $data = $this->report_repo->incomeExpense($req->from, $req->to, 6);
        return view('Pages.Report.income', $data);
    }

    // TRIAL BALANCE
    public function trial(Request $req)
    {
        $data = $this->report_repo->trialBalance($req->from, $req->to,5);
        return view('Pages.Report.trial', $data);
    }

    // EXPORTS
    public function exportCashbook(Request $req, $type = 'xlsx')
    {
        $from = $req->from;
        $to   = $req->to;

        return Excel::download(new CashbookExport($from, $to), 'cashbook_report_'.$from.'_'.$to.'.'.$type);
    }

    public function exportIncome(Request $req, $type = 'xlsx')
    {
        $from = $req->from;
        $to   = $req->to;

        return Excel::download(new IncomeExport($from, $to), 'income_expense_report_'.$from.'_'.$to.'.'.$type);
    }

    public function exportTrial(Request $req, $type = 'xlsx')
    {
        $from = $req->from;
        $to   = $req->to;

        return Excel::download(new TrialExport($from, $to), 'trial_balance_report_'.$from.'_'.$to.'.'.$type);
    }
}
