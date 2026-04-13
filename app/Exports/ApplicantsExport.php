<?php

namespace App\Exports;

use App\Models\Applicant;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;

class ApplicantsExport implements FromCollection, WithHeadings
{
    public function collection()
    {
        return Applicant::select('name', 'phone','total_marks','time')->get();
    }

    public function headings(): array
    {
        return ['Name', 'Phone','Total Marks','Time'];
    }
}

