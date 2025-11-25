<?php

namespace App\Exports;

use App\Http\Repository\ReportRepository;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;

class CashbookExport implements FromCollection, WithHeadings
{
    protected $from;
    protected $to;
    protected $repo;

    public function __construct($from = null, $to = null)
    {
        $this->from = $from;
        $this->to   = $to;
        $this->repo = new ReportRepository();
    }

    public function collection()
    {
        $data = $this->repo->cashbook($this->from, $this->to, 1000)['postings'];

        return $data->map(function ($p) {
            return [
                'Date' => $p->journalEntry->date->format('d/m/Y'),
                'Description' => $p->journalEntry->description,
                'Debit' => $p->debit,
                'Credit' => $p->credit,
                'Running Balance' => $p->running_balance,
            ];
        });
    }

    public function headings(): array
    {
        return ['Date', 'Description', 'Debit', 'Credit', 'Running Balance'];
    }
}
