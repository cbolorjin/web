<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Subject;

class GpaController extends Controller
{
    public function index()
    {
        $subjects = Subject::all();

        $totalCredits = 0;
        $totalPoints = 0;

        foreach ($subjects as $s) {
            $point = $this->convertToPoint($s->grade_letter);
            $totalCredits += $s->credit;
            $totalPoints += $point * $s->credit;
        }

        $gpa = $totalCredits > 0 ? $totalPoints / $totalCredits : 0;

        return view('gpa.index', compact('subjects', 'gpa'));
    }

    public function store(Request $request)
    {
        Subject::create($request->only('name','grade_letter','credit'));
        return back();
    }

    public function delete($id)
    {
        Subject::findOrFail($id)->delete();
        return back();
    }

    public function edit($id)
    {
        $subject = Subject::findOrFail($id);
        return view('gpa.edit', compact('subject'));
    }

    public function update(Request $request, $id)
    {
        $subject = Subject::findOrFail($id);
        $subject->update($request->only('name','grade_letter','credit'));
        return redirect('/gpa');
    }

    private function convertToPoint($grade)
    {
        $map = [
            'A'=>4.0,'A-'=>3.7,'B+'=>3.3,'B'=>3.0,'B-'=>2.7,
            'C+'=>2.3,'C'=>2.0,'C-'=>1.7,'D+'=>1.3,'D'=>1.0,'D-'=>0.7,'F'=>0
        ];

        return $map[$grade] ?? 0;
    }
}