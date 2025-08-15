<?php

    namespace App\Http\Controllers\Admin;

    use App\Http\Controllers\Controller;
    use App\Models\Feedback;
    use Carbon\Carbon;
    use Illuminate\Http\Request;

    class FeedbackController extends Controller
    {
        public function index()
        {
            $feedbacks = Feedback::latest()->paginate(15);
            return view('admin.feedbacks.index', compact('feedbacks'));
        }

        public function show(Feedback $feedback)
        {
            // Tandai sebagai sudah dibaca jika belum
            if (is_null($feedback->read_at)) {
                $feedback->update(['read_at' => Carbon::now()]);
            }
            return view('admin.feedbacks.show', compact('feedback'));
        }

        public function destroy(Feedback $feedback)
        {
            $feedback->delete();
            return redirect()->route('feedbacks.index')->with('success', 'Pesan berhasil dihapus.');
        }
    }
    