<?php

namespace App\Http\Controllers;

use App\Models\WorkLog;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;
use Illuminate\Http\RedirectResponse;

class WorkLogController extends Controller
{
    /**
     * R: 一覧表示 (Read)
     */
    public function index(Request $request): View
    {
        // ログイン中のユーザーに紐づく工数のみを取得
        $workLogs = $request->user()->workLogs()->orderBy('work_date', 'desc')->get();

        return view('work_logs.index', compact('workLogs'));
    }

    /**
     * C: 登録画面表示 (Create)
     */
    public function create(): View
    {
        return view('work_logs.create');
    }

    /**
     * C: 登録処理 (Store)
     */
    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'project_name' => 'required|string|max:255',
            'work_date'    => 'required|date',
            'hours'        => 'required|numeric|min:0.1|max:24',
            'description'  => 'nullable|string',
        ]);

        // 認証ユーザーのIDを自動で紐付けて保存
        $request->user()->workLogs()->create($validated);

        return redirect()->route('work_logs.index')
            ->with('status', '工数を登録しました！');
    }

    /**
     * R: 詳細表示 (Show)
     */
    public function show(WorkLog $workLog): View
    {
        // 本人のデータか確認
        if ($workLog->user_id !== Auth::id()) {
            abort(403);
        }

        return view('work_logs.show', compact('workLog'));
    }

    /**
     * U: 編集画面表示 (Edit)
     */
    public function edit(WorkLog $workLog): View
    {
        // 本人のデータか確認
        if ($workLog->user_id !== Auth::id()) {
            abort(403);
        }

        return view('work_logs.edit', compact('workLog'));
    }

    /**
     * U: 更新処理 (Update)
     */
    public function update(Request $request, WorkLog $workLog): RedirectResponse
    {
        // 本人のデータか確認
        if ($workLog->user_id !== Auth::id()) {
            abort(403);
        }

        $validated = $request->validate([
            'project_name' => 'required|string|max:255',
            'work_date'    => 'required|date',
            'hours'        => 'required|numeric|min:0.1|max:24',
            'description'  => 'nullable|string',
        ]);

        $workLog->update($validated);

        return redirect()->route('work_logs.index')
            ->with('status', '工数を更新しました！');
    }

    /**
     * D: 削除処理 (Delete)
     */
    public function destroy(WorkLog $workLog): RedirectResponse
    {
        // 本人のデータか確認
        if ($workLog->user_id !== Auth::id()) {
            abort(403);
        }

        $workLog->delete();

        return redirect()->route('work_logs.index')
            ->with('status', '工数を削除しました。');
    }
}