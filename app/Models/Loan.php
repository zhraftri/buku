<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Loan extends Model
{
    protected $fillable = [
        'user_id',
        'book_id',
        'borrow_date',
        'due_date',
        'returned_date',
        'fine',
        'status',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function book()
    {
        return $this->belongsTo(Book::class);
    }

    /**
     * Get the dynamic fine amount based on the current date.
     */
    public function getCalculatedFineAttribute()
    {
        if ($this->status === 'returned') {
            return $this->fine;
        }

        $dueDate = \Carbon\Carbon::parse($this->due_date)->startOfDay();
        $today = \Carbon\Carbon::today();

        if ($today->gt($dueDate)) {
            return $dueDate->diffInDays($today) * 1000;
        }

        return 0;
    }

    /**
     * Check if the loan is currently late.
     */
    public function getIsLateAttribute()
    {
        if ($this->status === 'returned') {
            return false;
        }
        return \Carbon\Carbon::parse($this->due_date)->isPast() && $this->status !== 'returned';
    }
}
