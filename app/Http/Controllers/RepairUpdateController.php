<?php

namespace App\Http\Controllers;

use App\Models\RepairRequest;
use App\Models\RepairUpdate;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Mail;

class RepairUpdateController extends Controller
{
    public function store(Request $request, $repairId)
    {
        $repair = RepairRequest::findOrFail($repairId);

        if (! auth()->check() || auth()->user()->role !== 'technician') {
            return redirect()->route('login')->with('error', 'กรุณาเข้าสู่ระบบช่างก่อน');
        }

        if (strcasecmp((string) $repair->assigned_to, (string) Auth::user()->email) !== 0) {
            abort(403);
        }

        $data = $request->validate([
            'status' => 'nullable|in:confirmed,in_progress,closed',
            'message' => 'nullable|string',
            'attachments' => 'nullable|array|max:5',
            'attachments.*' => 'nullable|file|max:51200|mimes:jpg,jpeg,png,heic,webp,mp4,mov,avi,mkv,webm'
        ]);

        $update = RepairUpdate::create([
            'repair_request_id' => $repair->id,
            'user_id' => Auth::id(),
            'status' => $data['status'] ?? null,
            'message' => $data['message'] ?? null,
            'attachments' => null,
        ]);

        $files = [];
        $allowed = ['jpg','jpeg','png','heic','webp','mp4','mov','avi','mkv','webm'];
        if ($request->hasFile('attachments')) {
            foreach ($request->file('attachments') as $file) {
                if (! $file->isValid()) continue;
                $ext = strtolower($file->getClientOriginalExtension());
                if (! in_array($ext, $allowed, true)) {
                    return back()->with('error', "ชนิดไฟล์ไม่รองรับ: .{$ext}");
                }
                $path = $file->store("repairs/{$repair->id}/updates");
                $files[] = $path;
            }
            if (count($files)) {
                $update->attachments = $files;
                $update->save();
            }
        }

        // update repair status if provided
        if (! empty($data['status'])) {
            $repair->status = $data['status'] === 'confirmed' ? 'open' : $data['status'];
            $repair->save();
        }

        // If closed, attempt to notify customer by email (best-effort)
        try {
            if ($data['status'] === 'closed') {
                $email = $repair->email ?? ($repair->user?->email ?? null);
                if ($email) {
                    $subject = "แจ้งเตือน: งานซ่อม #{$repair->id} เสร็จสิ้น";
                    $body = "งานซ่อมของท่าน (หมายเลข #{$repair->id}) ได้ดำเนินการเสร็จสิ้นแล้ว\n\nดูรายละเอียด: " . route('repairs.show', ['id' => $repair->id]);
                    Mail::raw($body, function ($m) use ($email, $subject) {
                        $m->to($email)->subject($subject);
                    });
                }
            }
        } catch (\Exception $e) {
            logger('repair-update-mail-error: '.$e->getMessage());
        }

        return back()->with('status', 'อัปเดตสถานะเรียบร้อยแล้ว');
    }

    public function downloadUpdateAttachment($repairId, $updateId, $index)
    {
        $repair = RepairRequest::findOrFail($repairId);
        $update = $repair->updates()->findOrFail($updateId);
        $path = $this->authorizedUpdateAttachmentPath($repair, $update, $index);

        return Storage::download($path);
    }

    public function previewUpdateAttachment($repairId, $updateId, $index)
    {
        $repair = RepairRequest::findOrFail($repairId);
        $update = $repair->updates()->findOrFail($updateId);
        $path = $this->authorizedUpdateAttachmentPath($repair, $update, $index);
        $mimeType = Storage::mimeType($path);

        abort_unless(
            $mimeType && (str_starts_with($mimeType, 'image/') || str_starts_with($mimeType, 'video/')) && $mimeType !== 'image/svg+xml',
            415
        );

        return Storage::response($path, basename($path), ['Cache-Control' => 'private, no-store'], 'inline');
    }

    private function authorizedUpdateAttachmentPath(RepairRequest $repair, RepairUpdate $update, $index): string
    {

        $user = Auth::user();
        $isAdmin = $user->role === 'admin';
        $isOwner = $repair->user_id === $user->id
            || ($repair->email && strcasecmp($repair->email, (string) $user->email) === 0);
        $isAssignedTechnician = $user->role === 'technician'
            && strcasecmp((string) $repair->assigned_to, (string) $user->email) === 0;

        if (! $isAdmin && ! $isOwner && ! $isAssignedTechnician) {
            abort(403);
        }

        $files = $update->attachments ?? [];
        if (! isset($files[$index])) {
            abort(404);
        }
        $path = $files[$index];
        abort_unless(Storage::exists($path), 404);

        return $path;
    }
}
