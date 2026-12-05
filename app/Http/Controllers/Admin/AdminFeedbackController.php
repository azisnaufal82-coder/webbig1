<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Feedback;
use Illuminate\Http\Request;

class AdminFeedbackController extends Controller
{
    public function index(Request $request)
    {
        $tipe = (string) $request->query('tipe', '');

        $items = Feedback::query()
            ->with('user:id,username')
            ->when($tipe !== '', fn ($w) => $w->where('tipe', $tipe))
            ->latest()
            ->paginate(10)
            ->withQueryString();

        return view('admin.feedback.index', compact('items', 'tipe'));
    }

    public function destroy(Feedback $feedback)
    {
        $feedback->delete();

        return back()->with('success', 'Feedback berhasil dihapus.');
    }
}
