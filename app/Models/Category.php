<?php



namespace App\Models;



use Illuminate\Database\Eloquent\Model;

use Illuminate\Database\Eloquent\Factories\HasFactory;



use App\Models\Book;



class Category extends Model

{

    use HasFactory;



    protected $table = 'categories';

   

    public $timestamps = false;



    protected $fillable = [

        'name',

        'description',

        'icon_path'

    ];



    public function books()

    {

        return $this->belongsToMany(Book::class, 'book_category', 'category_id', 'book_id');

    }

}