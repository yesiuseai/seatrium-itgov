<?php

namespace App\Http\Controllers;

use App\Models\AuditLog;
use Illuminate\Http\Request;

class AuditLogController extends Controller
{
    public function index(Request $request)
    {
        $logs = AuditLog::query()
            ->when($request->filled('search'), function ($q) use ($request) {
                $search = $request->search;
                $q->where(fn ($w) => $w
                    ->where('user_name', 'like', "%{$search}%")
                    ->orWhere('record_reference', 'like', "%{$search}%")
                    ->orWhere('details', 'like', "%{$search}%"));
            })
            ->when($request->filled('module'), fn ($q) => $q->where('module', $request->module))
            ->when($request->filled('action'), fn ($q) => $q->where('action', $request->action))
            ->orderByDesc('created_at')
            ->paginate(25)
            ->withQueryString();

        $modules = AuditLog::distinct()->orderBy('module')->pluck('module');
        $actions = AuditLog::distinct()->orderBy('action')->pluck('action');

        return view('audit.index', compact('logs', 'modules', 'actions'));
    }
}
