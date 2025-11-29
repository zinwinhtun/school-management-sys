<?php

namespace App\Exports;

use App\Http\Repository\ReportRepository;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;

class TrialExport implements FromCollection, WithHeadings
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
        $data = $this->repo->trialBalance($this->from, $this->to, 1000)['data'];

        return collect($data)->map(function ($row) {
            return [
                'Account' => $row['name'],
                'Type' => $row['type'],
                'Debit' => $row['debit'],
                'Credit' => $row['credit'],
                'Balance' => $row['balance'],
            ];
        });
    }

    public function headings(): array
    {
        return ['Account', 'Type', 'Debit', 'Credit', 'Balance'];
    }
}
