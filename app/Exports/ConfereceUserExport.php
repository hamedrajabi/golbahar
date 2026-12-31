<?php

namespace App\Exports;

use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Illuminate\Support\Facades\DB;

class ConfereceUserExport implements FromCollection, WithHeadings
{
    protected $conference_id;

    // Constructor to accept parameters
    public function __construct($conference_id = null)
    {
        $this->conference_id = $conference_id;
    }
    /**
    * @return \Illuminate\Support\Collection
    */
    public function collection()
    {

        $collection = collect([]);

        $posts = DB::select('select distinct name,tell FROM conference_users where conference_id='.$this->conference_id.' ; ');
        foreach ($posts  as $post) 
        {
            try
            {
                $Gamesobj = (object)[];
                $Gamesobj -> name = $post->name;
                $Gamesobj -> tell = $post->tell;

                
                $collection->push($Gamesobj);
               
            }
            catch (Exception $e) {
            

            }

            
        }
        //$average = $collection->push($Gamesobj);
        return  $collection;

       
    }

    public function headings(): array
    {
        return [
            'نام',
            'موبایل'
        ];
    }


}
