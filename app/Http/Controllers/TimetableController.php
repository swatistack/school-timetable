<?php

namespace App\Http\Controllers;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Http\Request;
use App\Models\Timetable;

class TimetableController extends Controller
{
    public function index()
    {
        // pass static data: days & periods & grade
        $days = ['MON','TUE','WED','THU','FRI'];
        $periods = [
            '9:25-10:05','10:05-10:45','11:10-11:50','11:50-12:30',
            '1:10-1:50','1:50-2:30','2:35-3:15'
        ];
        $subjects = [
            'English','Mathematics','Social Science','Hindi','Malayalam','Music','Drawing','Computer Science','General Science','Yoga','Grammar','Physical Training','Karate','Creative English','PS/GK'
        ];


        return view('timetable', compact('days','periods','subjects'));
    }


    // fetch all timetable rows
    public function fetch()
    {
        $rows = Timetable::orderBy('day')->orderByRaw("FIELD(period,'9:25-10:05','10:05-10:45','11:10-11:50','11:50-12:30','1:10-1:50','1:50-2:30','2:35-3:15')")->get();
        return response()->json(['success' => true, 'data' => $rows]);
    }


    // store or update
    public function store(Request $request)
    {
        $data = $request->validate([
            'grade' => 'required|string',
            'day' => 'required|string',
            'period' => 'required|string',
            'subject' => 'required|string',
            'teacher_name' => 'nullable|string'
        ]);


        $row = Timetable::updateOrCreate(
            [
                'grade' => $data['grade'],
                'day' => $data['day'],
                'period' => $data['period']
            ],
            ['subject' => $data['subject'], 'teacher_name' => $data['teacher_name'] ?? null]
        );


        return response()->json(['success' => true, 'message' => 'Saved', 'data' => $row]);
    }


    public function update(Request $request)
    {
        $id = $request->id;
        $row = Timetable::find($id);
        if (!$row) return response()->json(['success' => false, 'message' => 'Not found'], 404);


        $row->update($request->only(['subject','teacher_name']));


        return response()->json(['success' => true, 'message' => 'Updated', 'data' => $row]);
    }


    public function destroy($id)
    {
        $row = Timetable::find($id);
        if (!$row) return response()->json(['success' => false, 'message' => 'Not found'], 404);
        $row->delete();
        return response()->json(['success' => true, 'message' => 'Deleted']);
    }
}

