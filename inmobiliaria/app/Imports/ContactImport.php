<?php
namespace App\Imports;
use App\Models\Contact;
use Maatwebsite\Excel\Concerns\ToModel;

class ContactImport implements ToModel
{
    /**
    * @param array $row
    *
    * @return \Illuminate\Database\Eloquent\Model|null
    */
    public function model(array $row)
    {
        return new Contact([
            'id' => $row[0],
            'type_form_id' => $row[1],
            'name' => $row[2],
            'phone' => $row[3],
            'email' => $row[4],
            'subject' => $row[5],
            'message' => $row[6],
            'address_ip' => $row[7],
            'redirect' => $row[8],
            'active' => $row[9],
        ]);
    }
}
