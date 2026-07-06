<?php

namespace App\Http\Controllers;

use App\Models\Ticket;
use App\Models\TicketReply;
use Illuminate\Http\Request;

class TicketController extends Controller
{
    // عرض كل تذاكر المستخدم
    public function index()
    {
        // جلب كل تذاكر المستخدم الحالي
        $tickets = Ticket::where('user_id', auth()->id())
            ->orderBy('created_at', 'desc')
            ->get();

        return view('Frontend.tickets.index', compact('tickets'));
    }

    //  حفظ تذكرة جديدة
    public function store(Request $request)
    {
        // Validation
        $request->validate([
            'subject' => 'required|string|max:255',
            'category' => 'required|in:billing,account,technical,general,feature,other',
            'priority' => 'required|in:low,medium,high',
            'description' => 'required|string|min:10',
        ]);

        // إنشاء التذكرة
        $ticket = Ticket::create([
            'user_id' => auth()->id(),
            'ticket_number' => Ticket::generateTicketNumber(),
            'subject' => $request->subject,
            'category' => $request->category,
            'priority' => $request->priority,
            'status' => 'open',
            'description' => $request->description,
        ]);

        return redirect()->route('tickets.index')->with('success', 'Ticket created successfully!');
    }

    // عرض تفاصيل تذكرة محددة
    public function show($id)
    {
        // جلب التذكرة مع الردود والمستخدمين
        $ticket = Ticket::with(['user', 'replies.user'])
            ->where('id', $id)
            ->where('user_id', auth()->id()) // تأكد إنها تذكرة المستخدم
            ->firstOrFail();

        return view('Frontend.tickets.show', compact('ticket'));
    }

    // إضافة رد على التذكرة
    public function reply(Request $request, $id)
    {
        // Validation
        $request->validate([
            'message' => 'required|string|min:5',
        ]);

        // التأكد من أن التذكرة تابعة للمستخدم الحالي
        $ticket = Ticket::where('id', $id)
            ->where('user_id', auth()->id())
            ->firstOrFail();

        // التأكد من أن التذكرة ليست مغلقة
        if ($ticket->status == 'closed') {
            return redirect()->route('tickets.show', $id)
                ->with('error', 'Cannot reply to a closed ticket.');
        }

        // إنشاء الرد
        TicketReply::create([
            'ticket_id' => $ticket->id,
            'user_id' => auth()->id(),
            'message' => $request->message,
            'is_admin' => false, // المستخدم العادي
        ]);

        // تحديث وقت آخر تعديل للتذكرة
        $ticket->touch();

        return redirect()->route('tickets.show', $id)
            ->with('success', 'Your reply has been added successfully!');
    }

    // إغلاق التذكرة
    public function close($id)
    {
        // التأكد من أن التذكرة تابعة للمستخدم الحالي
        $ticket = Ticket::where('id', $id)
            ->where('user_id', auth()->id())
            ->firstOrFail();

        // التأكد من أن التذكرة ليست مغلقة مسبقاً
        if ($ticket->status == 'closed') {
            return redirect()->route('tickets.show', $id)
                ->with('error', 'This ticket is already closed.');
        }

        // تغيير الحالة إلى مغلق
        $ticket->status = 'closed';
        $ticket->save();

        return redirect()->route('tickets.show', $id)
            ->with('success', 'Ticket has been closed successfully!');
    }
}
