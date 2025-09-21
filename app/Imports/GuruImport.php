<?php

namespace App\Imports;

use App\Guru;
use Illuminate\Support\Collection;
use Maatwebsite\Excel\Concerns\ToCollection;

class GuruImport implements ToCollection
{
     protected $importedData = [];
    /**
     * @param array $row
     *
     * @return \Illuminate\Database\Eloquent\Model|null
     */
    public function collection(Collection $collection)
    {
        foreach ($collection as $key => $row) {
            if ($key >= 1 && $row[1] != '') { // skip header row
                $this->importedData[] = [
                    'kode' => $row[0],
                    'nama_lengkap' => $row[1],
                ];
            }
        }
    }

    public function getData()
    {
        return $this->importedData;
    }
}
