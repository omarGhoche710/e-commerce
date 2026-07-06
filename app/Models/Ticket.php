<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Ticket extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'ticket_number',
        'subject',
        'category',
        'priority',
        'status',
        'description',
    ];

    // علاقة: كل تذكرة تابعة لمستخدم واحد
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    // علاقة: كل تذكرة فيها ردود كثيرة
    public function replies()
    {
        return $this->hasMany(TicketReply::class);
    }

    // دالة لتوليد رقم التذكرة تلقائياً
    public static function generateTicketNumber()
    {
        $lastTicket = self::orderBy('id', 'desc')->first();
        $number = $lastTicket ? $lastTicket->id + 1 : 1;
        return 'TKT-' . str_pad($number, 4, '0', STR_PAD_LEFT);
    }

    // دالة للحصول على لون الـ Status
    public function getStatusColorAttribute()
    {
        return [
            'open' => 'orange',
            'in_progress' => 'blue',
            'resolved' => 'green',
            'closed' => 'gray',
        ][$this->status] ?? 'gray';
    }

    // دالة للحصول على نص الـ Status
    public function getStatusLabelAttribute()
    {
        return [
            'open' => 'Open',
            'in_progress' => 'In Progress',
            'resolved' => 'Resolved',
            'closed' => 'Closed',
        ][$this->status] ?? $this->status;
    }

    // دالة للحصول على نص الـ Category
    public function getCategoryLabelAttribute()
    {
        return [
            'billing' => 'Billing & Payments',
            'account' => 'Account & Login',
            'technical' => 'Technical Issue',
            'general' => 'General Question',
            'feature' => 'Feature Request',
            'other' => 'Other',
        ][$this->category] ?? $this->category;
    }

    // دالة للحصول على نص الـ Priority
    public function getPriorityLabelAttribute()
    {
        return [
            'low' => 'Low',
            'medium' => 'Medium',
            'high' => 'High',
        ][$this->priority] ?? $this->priority;
    }
}
