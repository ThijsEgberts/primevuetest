<?php

namespace App\Imports;

use App\Models\Book;
use App\repositories\BookRepository;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Validator;
use Maatwebsite\Excel\Concerns\ToCollection;
use Maatwebsite\Excel\Concerns\ToModel;
use Maatwebsite\Excel\Concerns\WithHeadingRow;
use Maatwebsite\Excel\Concerns\WithValidation;

class BooksImport implements ToCollection, WithHeadingRow
{
//    /**
//    * @param array $row
//    *
//    * @return \Illuminate\Database\Eloquent\Model|null
//    */
//    public function model(array $row)
//    {
//        return new Book([
//            'title'     => $row[0],
//            'year'      => $row[1],
//            'code'      => $row[2],
//            'country'   => $row[3],
//            'type'      => $row[4],
//        ]);
//    }

    private BookRepository $bookRepository;

    public function __construct(BookRepository $bookRepository)
    {
        $this->bookRepository = $bookRepository;
    }

    public function collection(Collection $collection)
    {
        Validator::make($collection->toArray(), [
            'title' => 'required',
            'year' => 'required|integer',
            'code' => 'required',
            'country' => 'required',
            'type' => 'required',
        ])->validate();

        foreach ($collection as $row) {
//            Validator::validate($row, [
//                'title' => ['required'],
//                'year' => ['required'],
//                'code' => ['required'],
//                'country' => ['required'],
//                'type' => ['required'],
//            ]);

            $this->bookRepository->create([
                'title'     => $row['title'],
                'year'      => $row['year'],
                'code'      => $row['code'],
                'country'   => $row['country'],
                'type'      => $row['type'],
            ]);
        }
    }

//    public function rules(): array
//    {
//        return [
//            'title' => ['required'],
//            'code' => ['required'],
//            'year' => ['required', 'integer'],
//            'country' => ['required'],
//            'type' => ['required'],
//        ];
//    }
}
