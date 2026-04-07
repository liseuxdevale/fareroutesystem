<?php
namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use App\Models\Report;
use Illuminate\Http\Request;

class ReportController extends Controller
{
    public function create() {
        return view('user.reports.create');
    }

    public function store(Request $request) {
        $request->validate([
            'issue_type'  => 'required',
            'description' => 'required|string|min:10',
            'name'        => 'nullable|string|max:255',
        ]);

        Report::create([
            'user_id'     => auth()->id(),
            'issue_type'  => $request->issue_type,
            'description' => $request->description,
            'name'        => $request->name,
            'status'      => 'pending',
        ]);

        return view('user.reports.confirmation');
    }
}
