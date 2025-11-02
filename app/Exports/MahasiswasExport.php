<?php

namespace App\Exports;

use App\Models\Mahasiswa;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;

class MahasiswasExport implements FromCollection, WithHeadings 
{
    protected $search;

    public function __construct($search = null)
    {
        $this->search = $search;
    }

    public function collection()
    {
        $query = Mahasiswa::query();

        if ($this->search) {
            $query->where(function($qry) {
                $qry->where('nama', 'like', "%{$this->search}%")
                    ->orWhere('nim', 'like', "%{$this->search}%")
                    ->orWhere('email', 'like', "%{$this->search}%");
            });
        }

        return $query->select('id', 'nama', 'nim', 'email', 'created_at')->get();
    }

    public function headings(): array
    {
        return ['ID', 'Nama', 'NIM', 'Email', 'Dibuat Pada'];
    }
}
