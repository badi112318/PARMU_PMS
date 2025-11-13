<?php

namespace App\Exports;

use App\Models\Alphalist;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;
use Maatwebsite\Excel\Concerns\WithEvents;
use Maatwebsite\Excel\Events\AfterSheet;

class AlphalistExport implements FromCollection, WithHeadings, WithMapping, WithEvents
{
    protected $filters;

    // constructor para ma-pass yung filter (halimbawa gender = Female)
    public function __construct($filters = [])
    {
        $this->filters = $filters;
    }

    /**
     * Kunin yung collection na ie-export
     */
    public function collection()
    {
        $query = Alphalist::query();

        // Apply filters kung meron
        if (!empty($this->filters['gender']) && $this->filters['gender'] !== 'all') {
            $query->where('gender', $this->filters['gender']);
        }

        if (!empty($this->filters['civil_status'])) {
            $query->where('civil_status', $this->filters['civil_status']);
        }

        // Pwede ka magdagdag pa dito ng ibang filters...

        return $query->get([
            'rank',
            'last_name',
            'first_name',
            'middle_name',
            'qual',
            'badge_number',
            'birthdate',
            'date_entered_service',
            'designation',
            'designation_date',
            'last_promotion_date',
            'degree_course',
            'trainigs',
            'pstatus',
            'pstatus_date',
            'rank_status',
            'unit',
            'sub_unit',
            'station',
            'gender',
            'civil_status',
            'religion',
            'email',
            'phone_number',
            'tin',
            'gsis_number',
            'philhealth_number',
            'address',
        ]);
    }

    /**
     * I-format bawat row (para maayos dates at iba pang fields)
     */
    public function map($row): array
    {
        return [
            $row->rank,
            $row->last_name,
            $row->first_name,
            $row->middle_name,
            $row->qual,
            $row->badge_number,
            $row->birthdate ? date('m/d/Y', strtotime($row->birthdate)) : null,
            $row->date_entered_service ? date('m/d/Y', strtotime($row->date_entered_service)) : null,
            $row->designation,
            $row->designation_date ? date('m/d/Y', strtotime($row->designation_date)) : null,
            $row->last_promotion_date ? date('m/d/Y', strtotime($row->last_promotion_date)) : null,
            $row->degree_course,
            $row->trainigs,
            $row->pstatus,
            $row->pstatus_date ? date('m/d/Y', strtotime($row->pstatus_date)) : null,
            $row->rank_status,
            $row->unit,
            $row->sub_unit,
            $row->station,
            $row->gender,
            $row->civil_status,
            $row->religion,
            $row->email,
            $row->phone_number,
            $row->tin,
            $row->gsis_number,
            $row->philhealth_number,
            $row->address,
        ];
    }

    /**
     * Lagyan ng headings yung Excel file
     */
    public function headings(): array
    {
        return [
            'Rank',
            'Last Name',
            'First Name',
            'Middle Name',
            'Qual',
            'Badge Number',
            'BirthDate',
            'Date Entered Service',
            'Designation',
            'Designation Date',
            'Last Promotion Date',
            'Degree Course',
            'Trainings',
            'PStatus',
            'PStatus Date',
            'Rank Status',
            'Unit',
            'Sub Unit',
            'Station',
            'Gender',
            'Civil Status',
            'Religion',
            'Email',
            'Phone Number',
            'TIN',
            'GSIS Number',
            'PhilHealth Number',
            'Address',
        ];
    }

    /**
     * Auto-size lahat ng columns gamit AfterSheet event
     */
    public function registerEvents(): array
    {
        return [
            AfterSheet::class => function (AfterSheet $event) {
                foreach (range('A', 'Z') as $col) {
                    $event->sheet->getDelegate()->getColumnDimension($col)->setAutoSize(true);
                }

                // kung lalagpas sa Z, dagdag pa:
                foreach (range('AA', 'AD') as $col) {
                    $event->sheet->getDelegate()->getColumnDimension($col)->setAutoSize(true);
                }
            },
        ];
    }
}
