<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Models\Ticket;
use App\Models\TicketReply;
use Illuminate\Http\Request;

class AdminTicketController extends Controller
{
    // عرض كل التذاكر
    public function index()
    {
        // جلب كل التذاكر مع بيانات المستخدمين
        $tickets = Ticket::with('user')
            ->orderBy('created_at', 'desc')
            ->get();

        // إحصائيات
        $stats = [
            'total' => Ticket::count(),
            'open' => Ticket::where('status', 'open')->count(),
            'in_progress' => Ticket::where('status', 'in_progress')->count(),
            'resolved' => Ticket::where('status', 'resolved')->count(),
            'closed' => Ticket::where('status', 'closed')->count(),
        ];

        return view('backend.tickets.index', compact('tickets', 'stats'));
    }

    // عرض تفاصيل تذكرة محددة
    public function show($id)
    {
        // جلب التذكرة مع كل المعلومات
        $ticket = Ticket::with(['user', 'replies.user'])->findOrFail($id);

        return view('backend.tickets.show', compact('ticket'));
    }

    // إضافة رد من الأدمن
    public function reply(Request $request, $id)
    {
        // Validation
        $request->validate([
            'message' => 'required|string|min:5',
        ]);

        // جلب التذكرة
        $ticket = Ticket::findOrFail($id);

        // إنشاء الرد
        TicketReply::create([
            'ticket_id' => $ticket->id,
            'user_id' => auth()->id(), // الأدمن الحالي
            'message' => $request->message,
            'is_admin' => true, // مهم جداً! هاد رد من أدمن
        ]);

        // تحديث وقت آخر تعديل
        $ticket->touch();

        return redirect()->route('admin.tickets.show', $id)
            ->with('success', 'Reply sent successfully!');
    }

    // إعادة فتح تذكرة مقفولة
    public function reopen($id)
    {
        $ticket = Ticket::findOrFail($id);

        // تحقق إذا كانت مقفولة
        if ($ticket->status != 'closed') {
            return redirect()->route('admin.tickets.show', $id)
                ->with('error', 'This ticket is not closed.');
        }

        // تغيير Status إلى Open
        $ticket->status = 'open';
        $ticket->save();

        return redirect()->route('admin.tickets.show', $id)
            ->with('success', 'Ticket has been reopened successfully!');
    }

    // تغيير حالة التذكرة
    public function updateStatus(Request $request, $id)
    {
        // Validation
        $request->validate([
            'status' => 'required|in:open,in_progress,resolved,closed',
        ]);

        $ticket = Ticket::findOrFail($id);

        // تغيير Status
        $ticket->status = $request->status;
        $ticket->save();

        // رسالة حسب الـ Status
        $messages = [
            'open' => 'Ticket marked as Open',
            'in_progress' => 'Ticket marked as In Progress',
            'resolved' => 'Ticket marked as Resolved',
            'closed' => 'Ticket has been closed',
        ];

        return redirect()->route('admin.tickets.show', $id)
            ->with('success', $messages[$request->status]);
    }

    // حذف التذكرة نهائياً
    public function destroy($id)
    {
        $ticket = Ticket::findOrFail($id);

        // حذف التذكرة (الردود بتنحذف تلقائياً بسبب onDelete cascade)
        $ticket->delete();

        return redirect()->route('admin.tickets.index')
            ->with('success', 'Ticket #' . $ticket->ticket_number . ' has been deleted successfully!');
    }
}


